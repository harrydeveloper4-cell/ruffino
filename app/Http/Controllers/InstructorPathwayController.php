<?php

namespace App\Http\Controllers;

use App\Models\ClassBooking;
use App\Models\InstructorApplication;
use App\Models\User;
use App\Notifications\InstructorApplicationDecision;
use App\Notifications\InstructorApplicationSubmitted;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class InstructorPathwayController extends Controller
{
    public function index(): View
    {
        $applications = InstructorApplication::with([
            'user.classBookings' => fn ($query) => $query
                ->whereNotNull('result_grade')
                ->whereNotNull('result_published_at')
                ->where('status', '!=', 'cancelled')
                ->with('poolClass'),
        ])->latest()->get();

        return view('admin.instructor-applications.index', compact('applications'));
    }

    public function approve(int $id): RedirectResponse
    {
        $approved = DB::transaction(function () use ($id): bool {
            $application = InstructorApplication::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($application->status !== 'pending') {
                return false;
            }

            $user = User::whereKey($application->user_id)->lockForUpdate()->firstOrFail();

            if (! $user->isStudent() || ! $this->hasPublishedResult($user->id)) {
                return false;
            }

            $user->update(['role' => 'instructor']);
            $application->update([
                'status' => 'approved',
                'reviewed_at' => now(),
            ]);

            return true;
        });

        if (! $approved) {
            return back()->with('error', 'This application is no longer eligible for approval.');
        }

        $application = InstructorApplication::with('user')->find($id);
        $application?->user?->notify(new InstructorApplicationDecision($application, true));

        return back()->with('success', 'Application approved. The student is now an instructor.');
    }

    public function reject(int $id): RedirectResponse
    {
        $rejected = DB::transaction(function () use ($id): bool {
            $application = InstructorApplication::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($application->status !== 'pending') {
                return false;
            }

            $application->update([
                'status' => 'rejected',
                'reviewed_at' => now(),
            ]);

            return true;
        });

        if (! $rejected) {
            return back()->with('error', 'Only pending applications can be rejected.');
        }

        $application = InstructorApplication::with('user')->find($id);
        $application?->user?->notify(new InstructorApplicationDecision($application, false));

        return back()->with('success', 'Instructor application rejected.');
    }

    public function applyForm(): RedirectResponse
    {
        return redirect()->route('student.dashboard');
    }

    public function submitApplication(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $this->hasPublishedResult($user->id)) {
            return back()->with('error', 'You can apply after your result has been published.');
        }

        $application = InstructorApplication::firstOrNew(['user_id' => $user->id]);

        if ($application->exists && $application->status === 'pending') {
            return back()->with('error', 'Your instructor application is already pending review.');
        }

        $application->fill([
            'status' => 'pending',
            'submitted_at' => now(),
            'reviewed_at' => null,
        ])->save();

        $admins = User::where('role', 'admin')->get();

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new InstructorApplicationSubmitted($application->loadMissing('user')));
        }

        return back()->with('success', 'Your instructor application has been sent to the admin.');
    }

    private function hasPublishedResult(int $userId): bool
    {
        return ClassBooking::where('user_id', $userId)
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('result_grade')
            ->whereNotNull('result_published_at')
            ->exists();
    }
}
