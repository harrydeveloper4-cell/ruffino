<?php

namespace App\Http\Controllers;

use App\Models\ClassBooking;
use App\Models\PoolClass;
use App\Notifications\ClassCancelled;
use App\Notifications\ClassConducted;
use App\Notifications\ResultPublished;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InstructorController extends Controller
{
    /**
     * Classes assigned to the signed-in instructor.
     */
    public function schedule(): View
    {
        $classes = PoolClass::where('instructor_id', auth()->id())
            ->withCount('bookings')
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('instructor.my-schedule', compact('classes'));
    }

    /**
     * Students who booked a seat in the given class.
     */
    public function classStudents(PoolClass $class): View|RedirectResponse
    {
        if (! $this->owns($class)) {
            return redirect()->route('instructor.my-schedule')->with('error', 'This class is not assigned to you.');
        }

        $bookings = ClassBooking::with('user')
            ->where('class_id', $class->id)
            ->where('status', '!=', 'cancelled')
            ->orderBy('id')
            ->get();

        return view('instructor.class-students', compact('class', 'bookings'));
    }

    /**
     * Mark an assigned class as conducted.
     */
    public function markConducted(PoolClass $class): RedirectResponse
    {
        if (! $this->owns($class)) {
            return back()->with('error', 'This class is not assigned to you.');
        }

        if ($class->status === 'cancelled') {
            return back()->with('error', 'A cancelled class cannot be marked as conducted.');
        }

        if ($class->status === 'completed') {
            return back()->with('error', 'This class is already marked as conducted.');
        }

        $class->update(['status' => 'completed']);

        $class->bookings()
            ->where('status', '!=', 'cancelled')
            ->with('user')
            ->get()
            ->each(fn (ClassBooking $booking) => $booking->user?->notify(new ClassConducted($class)));

        return back()->with('success', 'Class marked as conducted. You can now publish results.');
    }

    /**
     * Publish a result for one student's booking.
     */
    public function storeResult(Request $request, ClassBooking $booking): RedirectResponse
    {
        if (! $this->owns($booking->poolClass)) {
            return back()->with('error', 'This booking is not part of your class.');
        }

        if ($booking->poolClass->status !== 'completed') {
            return back()->with('error', 'Mark the class as conducted before publishing results.');
        }

        $validated = $request->validate([
            'result_grade' => ['required', 'string', 'max:20'],
            'result_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking->update([
            'result_grade' => $validated['result_grade'],
            'result_remarks' => $validated['result_remarks'] ?? null,
            'result_published_at' => now(),
        ]);

        $booking->loadMissing('user', 'poolClass');

        $booking->user?->notify(new ResultPublished($booking));

        return back()->with('success', 'Result published for '.$booking->user->name.'.');
    }

    /**
     * Upload a certificate document for one student's booking.
     */
    public function uploadCertificate(Request $request, ClassBooking $booking): RedirectResponse
    {
        if (! $this->owns($booking->poolClass)) {
            return back()->with('error', 'This booking is not part of your class.');
        }

        $validated = $request->validate([
            'certificate' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if ($booking->certificate_path) {
            Storage::disk('public')->delete($booking->certificate_path);
        }

        $file = $validated['certificate'];

        $booking->update([
            'certificate_path' => $file->store('certificates', 'public'),
            'certificate_name' => $file->getClientOriginalName(),
        ]);

        return back()->with('success', 'Certificate uploaded for '.$booking->user->name.'.');
    }

    /**
     * Cancel an assigned class and credit every paid student.
     */
    public function cancelClass(PoolClass $class): RedirectResponse
    {
        if (! $this->owns($class)) {
            return back()->with('error', 'This class is not assigned to you.');
        }

        if ($class->hasEnded()) {
            return back()->with('error', 'This class has already finished and cannot be cancelled.');
        }

        if ($class->status === 'cancelled') {
            return back()->with('error', 'This class is already cancelled.');
        }

        $students = $class->bookings()
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->with('user')
            ->get();

        $credited = $class->cancelAndRefundCredits();

        $students->each(fn (ClassBooking $booking) => $booking->user?->notify(new ClassCancelled($class)));

        return back()->with('success', "Class cancelled. {$credited} student(s) received 1 class credit each.");
    }

    /**
     * Whether the signed-in instructor runs the given class.
     */
    private function owns(?PoolClass $class): bool
    {
        return $class && (int) $class->instructor_id === (int) auth()->id();
    }
}
