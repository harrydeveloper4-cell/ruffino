<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\RequestService;
use App\Models\User;
use App\Notifications\ServiceRequestAdminActivity;
use App\Notifications\ServiceRequestAssigned;
use App\Notifications\ServiceRequestStatusUpdated;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index(): View
    {
        $services = Service::withCount('requests')->latest()->get();

        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create(): View
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created service.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified service.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $service->update($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified service.
     */
    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }

    public function adminRequests(): View
    {
        $serviceRequests = Service::with('requests.instructor')->get();
        $instructors = User::where('role', 'instructor')->orderBy('name')->get();

        return view('admin.services.requests', compact('serviceRequests', 'instructors'));
    }

    public function assignInstructor(Request $request, RequestService $serviceRequest): RedirectResponse
    {
        $validated = $request->validate([
            'instructor_id' => ['nullable', 'integer', 'exists:users,id,role,instructor'],
        ]);

        if ($serviceRequest->status === 'completed') {
            return back()->with('error', 'A completed service request cannot be reassigned.');
        }

        $instructorId = $validated['instructor_id'] ?? null;
        $status = $instructorId === null ? 'pending' : 'assigned';
        $hasChanged = (int) $serviceRequest->instructor_id !== (int) $instructorId
            || $serviceRequest->status !== $status;

        $serviceRequest->update([
            'instructor_id' => $instructorId,
            'status' => $status,
        ]);

        if ($hasChanged) {
            $message = $instructorId === null
                ? 'Your request is waiting for an instructor to be assigned.'
                : 'An instructor has been assigned to your request.';
            $this->notifyCustomer($serviceRequest, $message);

            if ($instructorId !== null) {
                User::find($instructorId)?->notify(
                    new ServiceRequestAssigned($serviceRequest->loadMissing('service'))
                );
            }
        }

        return redirect()->route('admin.services.requests')->with(
            'success',
            $instructorId === null
                ? 'Instructor assignment removed from the service request.'
                : 'Instructor assigned to the service request.'
        );
    }

    public function instructorRequests(): RedirectResponse
    {
        return redirect()->to(route('instructor.dashboard').'#service-requests');
    }

    public function acceptRequest(RequestService $serviceRequest): RedirectResponse
    {
        if (! $this->canUpdateAssignedRequest($serviceRequest, 'assigned')) {
            return back()->with('error', 'This service request is not available for you to accept.');
        }

        $serviceRequest->update(['status' => 'in_progress']);
        $this->notifyCustomer($serviceRequest, 'The assigned instructor has accepted your request and started working on it.');
        $this->notifyAdmins($serviceRequest, 'The assigned instructor has accepted the request and started working on it.');

        return back()->with('success', 'Service request accepted and marked as in progress.');
    }

    public function declineRequest(RequestService $serviceRequest): RedirectResponse
    {
        if (! $this->canUpdateAssignedRequest($serviceRequest, 'assigned')) {
            return back()->with('error', 'This service request is not available for you to reject.');
        }

        $serviceRequest->update(['status' => 'rejected']);
        $this->notifyCustomer($serviceRequest, 'The assigned instructor cannot take this request. Our team will review it and may assign another instructor.');
        $this->notifyAdmins($serviceRequest, 'The assigned instructor rejected the request. Another instructor may need to be assigned.');

        return back()->with('success', 'Service request rejected. Admin can assign another instructor.');
    }

    public function completeRequest(RequestService $serviceRequest): RedirectResponse
    {
        if (! $this->canUpdateAssignedRequest($serviceRequest, 'in_progress')) {
            return back()->with('error', 'Only an in-progress service request can be marked as completed.');
        }

        $serviceRequest->update(['status' => 'completed']);
        $this->notifyCustomer($serviceRequest, 'The instructor has confirmed that work on your service request is complete.');

        return back()->with('success', 'Service request marked as completed.');
    }

    private function canUpdateAssignedRequest(RequestService $serviceRequest, string $status): bool
    {
        return (int) $serviceRequest->instructor_id === (int) auth()->id()
            && $serviceRequest->status === $status;
    }

    private function notifyCustomer(RequestService $serviceRequest, string $message): void
    {
        Notification::route('mail', $serviceRequest->email)->notify(
            new ServiceRequestStatusUpdated($serviceRequest->load('service'), $message)
        );
    }

    private function notifyAdmins(RequestService $serviceRequest, string $message): void
    {
        $admins = User::where('role', 'admin')->get();

        if ($admins->isNotEmpty()) {
            Notification::send(
                $admins,
                new ServiceRequestAdminActivity($serviceRequest->loadMissing('service'), $message)
            );
        }
    }


    /**
     * Validation rules for creating/updating a service.
     *
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ];
    }
}
