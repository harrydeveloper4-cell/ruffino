<?php

namespace App\Http\Controllers;

use App\Models\ClassBooking;
use App\Models\Order;
use App\Models\PoolClass;
use App\Models\RequestService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Dashboard
    public function index(Request $request)
    {
        return view('dashboard.index');
    }

    // Admin Dashboard
    public function admin()
    {
        return view('admin.dashboard');
    }

    // Student Dashboard
    public function student(): View
    {
        $user = auth()->user();

        $bookings = ClassBooking::with('poolClass.instructor')
            ->where('user_id', $user->id)
            ->get();

        $upcoming = $bookings
            ->filter(fn (ClassBooking $booking) => $booking->status === 'confirmed'
                && $booking->poolClass
                && $booking->poolClass->status !== 'cancelled'
                && $booking->poolClass->startsAt()?->isFuture())
            ->sortBy(fn (ClassBooking $booking) => $booking->poolClass->startsAt())
            ->first();

        $results = $bookings
            ->filter(fn (ClassBooking $booking) => $booking->result_grade !== null)
            ->sortByDesc('result_published_at')
            ->values();

        $certificates = $bookings
            ->filter(fn (ClassBooking $booking) => $booking->certificate_path !== null)
            ->sortByDesc('result_published_at')
            ->values();

        $instructorApplication = $user->instructorApplication;
        $canApplyForInstructor = $bookings->contains(fn (ClassBooking $booking) => $booking->status !== 'cancelled'
            && $booking->result_grade !== null
            && $booking->result_published_at !== null);

        return view('student.dashboard', compact(
            'user',
            'upcoming',
            'results',
            'certificates',
            'instructorApplication',
            'canApplyForInstructor'
        ));
    }

    // Instructor Dashboard
    public function instructor(): View
    {
        $classes = PoolClass::where('instructor_id', auth()->id())
            ->withCount('bookings')
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        $upcoming = $classes
            ->filter(fn (PoolClass $class) => $class->status !== 'cancelled' && ! $class->hasEnded())
            ->values();

        $completed = $classes->where('status', 'completed')->values();

        $pendingResults = $completed->filter(fn (PoolClass $class) => ClassBooking::where('class_id', $class->id)
            ->where('status', '!=', 'cancelled')
            ->whereNull('result_grade')
            ->exists())
            ->count();

        $totalStudents = $classes->sum('bookings_count');
        $serviceRequests = RequestService::with('service')
            ->where('instructor_id', auth()->id())
            ->latest()
            ->get();

        return view('instructor.dashboard', compact(
            'classes',
            'upcoming',
            'completed',
            'pendingResults',
            'totalStudents',
            'serviceRequests'
        ));
    }

    // Customer Dashboard
    public function customer(): View
    {
        $user = auth()->user();

        $orders = Order::with('items.product')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $totalOrders = $orders->count();
        $totalSpent = $orders->where('payment_status', 'paid')->sum('total_amount');
        $pendingOrders = $orders->where('payment_status', 'pending')->count();
        $serviceRequests = RequestService::with(['service', 'instructor'])
            ->where('email', $user->email)
            ->latest()
            ->get();

        return view('customer.dashboard', compact(
            'user',
            'orders',
            'totalOrders',
            'totalSpent',
            'pendingOrders',
            'serviceRequests'
        ));
    }
}
