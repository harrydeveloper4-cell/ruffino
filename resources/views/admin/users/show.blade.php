@extends('layouts.admin-app')

@section('content')
<div class="space-y-6 max-w-4xl">
    <!-- Header & Back Button -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">User Profile Details</h1>
            <p class="text-sm text-slate-500 mt-1">Complete overview of {{ $user->name }}'s account.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">Edit User</a>
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">← Back</a>
        </div>
    </div>

    <!-- Basic Info -->
    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Full Name</span>
            <h3 class="text-lg font-bold text-slate-900 mt-1">{{ $user->name }}</h3>
        </div>
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Email Address</span>
            <p class="text-sm font-semibold text-indigo-600 mt-1">{{ $user->email }}</p>
        </div>
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Phone</span>
            <p class="text-sm font-semibold text-slate-800 mt-1">{{ $user->phone ?: 'N/A' }}</p>
        </div>
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Role</span>
            <p class="mt-1">
                <span class="px-2.5 py-1 text-xs font-semibold rounded-full
                    {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : '' }}
                    {{ $user->role === 'instructor' ? 'bg-amber-100 text-amber-700' : '' }}
                    {{ $user->role === 'student' ? 'bg-blue-100 text-blue-700' : '' }}
                    {{ $user->role === 'customer' ? 'bg-emerald-100 text-emerald-700' : '' }}">
                    {{ ucfirst($user->role) }}
                </span>
            </p>
        </div>
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</span>
            <p class="mt-1">
                <span class="px-2.5 py-1 text-xs font-bold rounded-full {{ $user->status ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                    {{ $user->status ? 'Active' : 'Inactive' }}
                </span>
            </p>
        </div>
        <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Joined</span>
            <p class="text-sm font-semibold text-slate-800 mt-1">{{ $user->created_at?->format('d M Y') }}</p>
        </div>
    </div>

    <!-- Address Info -->
    <div class="bg-white shadow-sm rounded-xl border border-slate-200 p-6">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Address Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
            <div>
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Address</span>
                <p class="text-slate-800 mt-1">{{ $user->address ?: 'N/A' }}</p>
            </div>
            <div>
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">City</span>
                <p class="text-slate-800 mt-1">{{ $user->city ?: 'N/A' }}</p>
            </div>
            <div>
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">State</span>
                <p class="text-slate-800 mt-1">{{ $user->state ?: 'N/A' }}</p>
            </div>
            <div>
                <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Zip Code</span>
                <p class="text-slate-800 mt-1">{{ $user->zipcode ?: 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
