@extends('layouts.admin-app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-slate-900">Admin Dashboard</h1>
    </div>

    <!-- Welcome Banner Card -->
    <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6">
        <h2 class="text-xl font-semibold text-slate-800 mb-2">Welcome, Admin!</h2>
        <p class="text-slate-600 text-sm">This is your central hub for managing the {{ $site_setting->site_name }} platform. Here you can oversee users, classes, services, orders, and other system settings securely.</p>
    </div>

    <!-- Stats / Management Grid Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- User Management Card -->
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-800 mb-2">User Management</h3>
                <p class="text-slate-600 text-sm mb-6">Manage all registered users, their roles, and permissions across the platform.</p>
            </div>
            <div>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-2 px-4 rounded-lg transition duration-200">View Users</a>
            </div>
        </div>

        <!-- Classes Management Card -->
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-800 mb-2">Classes Management</h3>
                <p class="text-slate-600 text-sm mb-6">Create pool classes, assign instructors, and manage all class bookings.</p>
            </div>
            <div>
                <a href="{{ route('admin.get-classes.index') }}" class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold py-2 px-4 rounded-lg transition duration-200">Manage Classes</a>
            </div>
        </div>

        <!-- Order Management Card -->
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-800 mb-2">Order Management</h3>
                <p class="text-slate-600 text-sm mb-6">Track and manage all shop orders, customer inquiries, and status updates.</p>
            </div>
            <div>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold py-2 px-4 rounded-lg transition duration-200">View Orders</a>
            </div>
        </div>

    </div>
</div>
@endsection