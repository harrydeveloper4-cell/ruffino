<?php

namespace App\Http\Controllers;

use App\Models\ClassBooking;
use App\Models\PoolClass;
use App\Models\User;
use App\Notifications\ClassCancelled;
use App\Notifications\InstructorAssignedToClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Str;

class ClassController extends Controller
{
    /**
     * Display a listing of the classes.
     */
    public function index(): View
    {
        $classes = PoolClass::withCount('bookings')->with('instructor')->latest()->get();

        return view('admin.classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new class.
     */
    public function create(): View
    {
        return view('admin.classes.create', ['instructors' => $this->instructors()]);
    }

    /**
     * Store a newly created class.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        if ($validated['type'] === 'online') {
            $validated['location_link'] = null;
            $validated['jitsi_room'] = Str::slug($validated['title']) . '-' . Str::lower(Str::random(10));
        } else {
            $validated['jitsi_room'] = null;
        }
        
        $class = PoolClass::create($validated);

        $this->notifyInstructorAssignment($class);

        return redirect()->route('admin.get-classes.index')->with('success', 'Class created successfully.');
    }

    /**
     * Show the form for editing the specified class.
     */
    public function edit(PoolClass $getClass): View
    {
        return view('admin.classes.edit', ['class' => $getClass, 'instructors' => $this->instructors()]);
    }

    /**
     * Update the specified class.
     */
    public function update(Request $request, PoolClass $getClass): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $previousInstructorId = $getClass->instructor_id;

        $getClass->update($validated);

        if ((int) $getClass->instructor_id !== (int) $previousInstructorId) {
            $this->notifyInstructorAssignment($getClass);
        }

        return redirect()->route('admin.get-classes.index')->with('success', 'Class updated successfully.');
    }

    /**
     * Remove the specified class.
     */
    public function destroy(PoolClass $getClass): RedirectResponse
    {
        $getClass->delete();

        return redirect()->route('admin.get-classes.index')->with('success', 'Class deleted successfully.');
    }

    /**
     * Cancel a scheduled class and credit every paid student.
     */
    public function cancelClassSchedule(PoolClass $class): RedirectResponse
    {
        if ($class->hasEnded()) {
            return back()->with('error', 'This class has already finished and cannot be cancelled.');
        }

        if ($class->status === 'cancelled') {
            return back()->with('error', 'This class is already cancelled.');
        }

        $students = $this->paidStudents($class);

        $credited = $class->cancelAndRefundCredits();

        $this->notifyCancelledStudents($class, $students);

        return back()->with('success', "Class cancelled. {$credited} student(s) received 1 class credit each.");
    }

    /**
     * Every class booking, for the admin list.
     */
    public function adminBookings(): View
    {
        $bookings = ClassBooking::with(['user', 'poolClass.instructor'])->latest()->get();

        return view('admin.class-bookings.index', compact('bookings'));
    }

    /**
     * Classes the signed-in student has booked.
     */
    public function studentClasses(): View
    {
        $bookings = ClassBooking::with('poolClass.instructor')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('student.my-classes', compact('bookings'));
    }

    /**
     * Cancel a single booking that belongs to the signed-in student.
     */
    public function cancelClass(ClassBooking $booking): RedirectResponse
    {
        if ($booking->user_id !== auth()->id()) {
            return back()->with('error', 'You are not authorized to cancel this booking.');
        }

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'This booking is already cancelled.');
        }

        if ($booking->poolClass?->hasEnded()) {
            return back()->with('error', 'This class has already finished.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled.');
    }

    /**
     * Download a certificate issued for a booking.
     */
    public function downloadCertificate(ClassBooking $booking): StreamedResponse|RedirectResponse
    {
        if ($booking->user_id !== auth()->id() && ! auth()->user()->isAdmin()) {
            return back()->with('error', 'You are not authorized to download this certificate.');
        }

        if (! $booking->certificate_path || ! Storage::disk('public')->exists($booking->certificate_path)) {
            return back()->with('error', 'Certificate is not available yet.');
        }

        return Storage::disk('public')->download(
            $booking->certificate_path,
            $booking->certificate_name ?: 'certificate'
        );
    }

    /**
     * Instructors available for assignment.
     */
    private function instructors(): Collection
    {
        return User::where('role', 'instructor')->orderBy('name')->get();
    }

    /**
     * Email the instructor when they are assigned to a class.
     */
    private function notifyInstructorAssignment(PoolClass $class): void
    {
        if (! $class->instructor_id) {
            return;
        }

        $class->loadMissing('instructor');

        $class->instructor?->notify(new InstructorAssignedToClass($class));
    }

    /**
     * The paid, non-cancelled bookings of a class.
     */
    private function paidStudents(PoolClass $class): Collection
    {
        return $class->bookings()
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->with('user')
            ->get();
    }

    /**
     * Email every affected student that the class was cancelled.
     */
    private function notifyCancelledStudents(PoolClass $class, Collection $bookings): void
    {
        foreach ($bookings as $booking) {
            $booking->user?->notify(new ClassCancelled($class));
        }
    }

    /**
     * Validation rules for creating/updating a class.
     *
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:online,onsite'],
            'location_link'   => ['required_if:type,onsite', 'nullable', 'url', 'max:500'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'date' => ['nullable', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'available_seats' => ['nullable', 'integer', 'min:0', 'max:50'],
            'instructor_id' => ['nullable', 'exists:users,id'],
            // 'status' => ['nullable', 'in:scheduled,completed,cancelled'],
        ];
    }
}
