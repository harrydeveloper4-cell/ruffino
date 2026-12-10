<?php

namespace Tests\Feature;

use App\Models\RequestService;
use App\Models\Service;
use App\Models\User;
use App\Notifications\ServiceRequestStatusUpdated;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ServiceRequestSubmissionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role');
            $table->timestamps();
        });

        Schema::create('request_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('address');
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time_window')->nullable();
            $table->text('describe')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
        });

        $migration = require base_path('database/migrations/2026_11_06_000000_expand_service_request_address.php');
        $migration->up();
        $migration = require base_path('database/migrations/2026_11_06_100000_add_instructor_to_request_services_table.php');
        $migration->up();
        $migration = require base_path('database/migrations/2026_11_06_120000_add_status_to_request_services_table.php');
        $migration->up();
        $migration = require base_path('database/migrations/2026_11_06_130000_repair_assigned_service_request_statuses.php');
        $migration->up();
    }

    public function test_service_modal_submission_is_saved_and_redirects_to_success_page(): void
    {
        Notification::fake();

        Service::create([
            'title' => 'Consulting Services',
            'description' => 'Consulting support',
        ]);

        $response = $this->post(route('submit-service-request'), [
            'selected_service' => 'Consulting Services',
            'first_name' => 'Ayesha',
            'last_name' => 'Khan',
            'work_email' => 'ayesha@example.com',
            'phone_number' => '555-0100',
            'requirements' => 'Facility location and requirements',
        ]);

        $response->assertRedirect(route('service-success'));
        $this->assertSame('text', Schema::getColumnType('request_services', 'address'));
        $this->assertDatabaseHas('request_services', [
            'name' => 'Ayesha Khan',
            'phone' => '555-0100',
            'email' => 'ayesha@example.com',
            'address' => 'Facility location and requirements',
        ]);

        $this->assertSame(
            Service::where('title', 'Consulting Services')->value('id'),
            RequestService::firstOrFail()->service_id
        );
        Notification::assertSentOnDemand(ServiceRequestStatusUpdated::class);
    }

    public function test_admin_can_assign_an_instructor_to_a_service_request(): void
    {
        Notification::fake();

        $service = Service::create([
            'title' => 'Consulting Services',
            'description' => 'Consulting support',
        ]);
        $serviceRequest = $service->requests()->create([
            'name' => 'Ayesha Khan',
            'phone' => '555-0100',
            'email' => 'ayesha@example.com',
            'address' => 'Facility location and requirements',
        ]);
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $instructor = User::create([
            'name' => 'Instructor User',
            'email' => 'instructor@example.com',
            'password' => 'password',
            'role' => 'instructor',
        ]);

        $response = $this->actingAs($admin)->post(
            route('admin.services.requests.assign', $serviceRequest),
            ['instructor_id' => $instructor->id]
        );

        $response->assertRedirect(route('admin.services.requests'));
        $this->assertDatabaseHas('request_services', [
            'id' => $serviceRequest->id,
            'instructor_id' => $instructor->id,
            'status' => 'assigned',
        ]);
        Notification::assertSentOnDemand(ServiceRequestStatusUpdated::class);
    }

    public function test_admin_cannot_assign_a_non_instructor_to_a_service_request(): void
    {
        $service = Service::create([
            'title' => 'Consulting Services',
            'description' => 'Consulting support',
        ]);
        $serviceRequest = $service->requests()->create([
            'name' => 'Ayesha Khan',
            'phone' => '555-0100',
            'email' => 'ayesha@example.com',
            'address' => 'Facility location and requirements',
        ]);
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $student = User::create([
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => 'password',
            'role' => 'student',
        ]);

        $response = $this->actingAs($admin)->from(route('admin.services.requests'))->post(
            route('admin.services.requests.assign', $serviceRequest),
            ['instructor_id' => $student->id]
        );

        $response->assertSessionHasErrors('instructor_id');
        $this->assertDatabaseHas('request_services', [
            'id' => $serviceRequest->id,
            'instructor_id' => null,
        ]);
    }

    public function test_instructor_can_reject_then_admin_reassign_and_instructor_can_complete_work(): void
    {
        Notification::fake();

        $service = Service::create([
            'title' => 'Consulting Services',
            'description' => 'Consulting support',
        ]);
        $serviceRequest = $service->requests()->create([
            'name' => 'Ayesha Khan',
            'phone' => '555-0100',
            'email' => 'ayesha@example.com',
            'address' => 'Facility location and requirements',
            'status' => 'assigned',
        ]);
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $firstInstructor = User::create([
            'name' => 'First Instructor',
            'email' => 'first-instructor@example.com',
            'password' => 'password',
            'role' => 'instructor',
        ]);
        $secondInstructor = User::create([
            'name' => 'Second Instructor',
            'email' => 'second-instructor@example.com',
            'password' => 'password',
            'role' => 'instructor',
        ]);
        $serviceRequest->update(['instructor_id' => $firstInstructor->id]);

        $this->actingAs($firstInstructor)
            ->post(route('instructor.service-requests.decline', $serviceRequest))
            ->assertRedirect();
        $this->assertDatabaseHas('request_services', [
            'id' => $serviceRequest->id,
            'status' => 'rejected',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.services.requests.assign', $serviceRequest), [
                'instructor_id' => $secondInstructor->id,
            ])
            ->assertRedirect(route('admin.services.requests'));
        $this->assertDatabaseHas('request_services', [
            'id' => $serviceRequest->id,
            'instructor_id' => $secondInstructor->id,
            'status' => 'assigned',
        ]);

        $this->actingAs($secondInstructor)
            ->post(route('instructor.service-requests.accept', $serviceRequest))
            ->assertRedirect();
        $this->assertDatabaseHas('request_services', [
            'id' => $serviceRequest->id,
            'status' => 'in_progress',
        ]);

        $this->post(route('instructor.service-requests.complete', $serviceRequest))
            ->assertRedirect();
        $this->assertDatabaseHas('request_services', [
            'id' => $serviceRequest->id,
            'status' => 'completed',
        ]);

        Notification::assertSentOnDemand(ServiceRequestStatusUpdated::class, 4);
    }

    public function test_existing_assigned_request_with_pending_status_is_repaired_and_can_be_accepted(): void
    {
        Notification::fake();

        $service = Service::create([
            'title' => 'Consulting Services',
            'description' => 'Consulting support',
        ]);
        $instructor = User::create([
            'name' => 'Instructor User',
            'email' => 'instructor@example.com',
            'password' => 'password',
            'role' => 'instructor',
        ]);
        $serviceRequest = $service->requests()->create([
            'name' => 'Ayesha Khan',
            'phone' => '555-0100',
            'email' => 'ayesha@example.com',
            'address' => 'Facility location and requirements',
            'instructor_id' => $instructor->id,
            'status' => 'pending',
        ]);

        $migration = require base_path('database/migrations/2026_11_06_130000_repair_assigned_service_request_statuses.php');
        $migration->up();

        $this->actingAs($instructor)
            ->post(route('instructor.service-requests.accept', $serviceRequest))
            ->assertSessionHas('success', 'Service request accepted and marked as in progress.');

        $this->assertDatabaseHas('request_services', [
            'id' => $serviceRequest->id,
            'instructor_id' => $instructor->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_instructor_cannot_update_an_unassigned_service_request(): void
    {
        Notification::fake();

        $service = Service::create([
            'title' => 'Consulting Services',
            'description' => 'Consulting support',
        ]);
        $serviceRequest = $service->requests()->create([
            'name' => 'Ayesha Khan',
            'phone' => '555-0100',
            'email' => 'ayesha@example.com',
            'address' => 'Facility location and requirements',
            'status' => 'assigned',
        ]);
        $instructor = User::create([
            'name' => 'Instructor User',
            'email' => 'instructor@example.com',
            'password' => 'password',
            'role' => 'instructor',
        ]);

        $this->actingAs($instructor)
            ->post(route('instructor.service-requests.accept', $serviceRequest))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('request_services', [
            'id' => $serviceRequest->id,
            'instructor_id' => null,
            'status' => 'assigned',
        ]);
        Notification::assertNothingSent();
    }

    public function test_customer_dashboard_shows_only_service_requests_for_the_signed_in_email(): void
    {
        $customer = User::create([
            'name' => 'Ayesha Khan',
            'email' => 'ayesha@example.com',
            'password' => 'password',
            'role' => 'customer',
        ]);
        $instructor = User::create([
            'name' => 'Assigned Instructor',
            'email' => 'instructor@example.com',
            'password' => 'password',
            'role' => 'instructor',
        ]);
        $service = Service::create([
            'title' => 'Consulting Services',
            'description' => 'Consulting support',
        ]);
        $service->requests()->create([
            'name' => 'Ayesha Khan',
            'phone' => '555-0100',
            'email' => $customer->email,
            'address' => 'My facility requirements',
            'instructor_id' => $instructor->id,
            'status' => 'in_progress',
        ]);
        $service->requests()->create([
            'name' => 'Someone Else',
            'phone' => '555-0200',
            'email' => 'someone-else@example.com',
            'address' => 'Private requirements',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($customer)->get(route('customer.dashboard'));

        $response->assertOk()
            ->assertSee('My Service Requests')
            ->assertSee('Consulting Services')
            ->assertSee('Assigned Instructor')
            ->assertSee('In progress')
            ->assertSee('My facility requirements')
            ->assertDontSee('Private requirements')
            ->assertDontSee('Someone Else');
    }
}
