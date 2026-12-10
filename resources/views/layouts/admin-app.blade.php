<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $site_setting->site_name ?? 'Marina Trader' }} - Admin Dashboard</title>

        <link rel="icon" href="{{ asset($site_setting->logo) }}" type="image/png">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts & Tailwind CSS (Vite) -->
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- DataTables Tailwind Theme -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.tailwindcss.min.css">
        <style>
            .dataTables_length select {
                background-position: right !important;
                width: 50px !important;
            }
            .dataTables_wrapper .dataTables_filter input {
                border: 1px solid #cbd5e1;
                border-radius: 0.5rem;
                padding: 0.5rem 0.85rem;
                background-color: #ffffff;
                font-size: 0.875rem;
                color: #1e293b;
                outline: none;
                box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
                margin-left: 0.5rem;
            }
            .dataTables_wrapper .dataTables_filter input:focus {
                border-color: #6366f1;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
            }
            .dataTables_wrapper .dataTables_length select {
                border: 1px solid #cbd5e1;
                border-radius: 0.5rem;
                padding: 0.4rem 2.2rem 0.4rem 0.75rem;
                background-color: #ffffff;
                font-size: 0.875rem;
                color: #1e293b;
                outline: none;
                box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            }
            .dataTables_wrapper .dataTables_length select:focus {
                border-color: #6366f1;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
            }
            .dataTables_wrapper .dataTables_info {
                font-size: 0.875rem;
                color: #64748b;
                padding-top: 1rem;
            }
            .dataTables_wrapper .dataTables_paginate { padding-top: 0.75rem; }
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                border: 1px solid #cbd5e1 !important;
                background: #ffffff !important;
                color: #334155 !important;
                border-radius: 0.5rem !important;
                padding: 0.4rem 0.8rem !important;
                margin: 0 2px !important;
                font-size: 0.875rem !important;
                font-weight: 500 !important;
                box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
                transition: all 0.15s ease-in-out;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
                background: #f1f5f9 !important;
                border-color: #94a3b8 !important;
                color: #0f172a !important;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button.current,
            .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
                background: #4f46e5 !important;
                border-color: #4f46e5 !important;
                color: #ffffff !important;
                box-shadow: 0 1px 3px 0 rgba(79, 70, 229, 0.3);
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
            .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
                background: #f8fafc !important;
                border-color: #e2e8f0 !important;
                color: #cbd5e1 !important;
                cursor: not-allowed !important;
                box-shadow: none !important;
            }
        </style>
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-slate-100 text-slate-800">
        <div class="min-h-screen flex">
            
            <!-- Sidebar (Black Theme) -->
            <aside class="w-64 bg-black text-slate-200 flex flex-col hidden md:flex border-r border-zinc-800">
                <!-- Logo Area -->
                <div class="h-20 flex items-center justify-center px-6 bg-black border-b border-zinc-800">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center">
        <img src="{{ asset($site_setting->logo) }}" alt="{{ $site_setting->site_name ?? 'Marina Trader' }} Logo" class="h-16 w-auto object-contain">
    </a>
</div>

                @include('layouts.admin-sidebar')

                <!-- Sidebar Footer / Logout -->
                <div class="p-4 border-t border-zinc-800 bg-black">
                    <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 rounded-lg text-sm font-bold transition {{ request()->routeIs('profile.edit*') ? 'bg-zinc-900 text-white font-semibold shadow-inner border border-zinc-800' : 'text-slate-300 hover:bg-zinc-900 hover:text-white' }}">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-4 py-2 text-sm font-medium text-red-400 hover:bg-zinc-900 rounded-lg transition">
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Top Navbar (Black Theme) -->
                <header class="h-16 bg-black border-b border-zinc-800 flex items-center justify-between px-6 shadow-sm text-white">
                    <div class="font-semibold text-slate-200">
                        Welcome back, {{ auth()->user()->name ?? 'Admin' }}
                    </div>

                    <!-- User Dropdown (Alpine.js) -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = ! open" class="flex items-center space-x-2 text-sm font-medium text-slate-200 hover:text-white focus:outline-none bg-zinc-900 hover:bg-zinc-800 px-3.5 py-2 rounded-lg border border-zinc-800 transition">
                            <span>{{ ucfirst(auth()->user()->role ?? 'admin') }}</span>
                            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu Options -->
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-zinc-900 rounded-lg shadow-xl py-1 border border-zinc-800 z-50" style="display: none;">
                            <div class="px-4 py-2 text-xs text-slate-400 border-b border-zinc-800">
                                Logged in as <span class="font-bold text-slate-200">{{ ucfirst(auth()->user()->role ?? 'Admin') }}</span>
                            </div>
                            <span class="block px-4 py-2 text-sm text-slate-200 font-medium bg-zinc-900/50">
                                {{ auth()->user()->name ?? 'Admin User' }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-zinc-800 transition">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <!-- Page Body Content -->
                <main class="flex-1 p-6 lg:p-8 bg-slate-100">
                    @if(session('success'))
                        <div class="mb-6 p-4 text-sm text-emerald-800 rounded-lg bg-emerald-50 border border-emerald-200" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-6 p-4 text-sm text-rose-800 rounded-lg bg-rose-50 border border-rose-200" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="mb-6 p-4 text-sm text-rose-800 rounded-lg bg-rose-50 border border-rose-200" role="alert">
                            <p class="font-semibold mb-1">Please fix the following errors:</p>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>

        </div>
        <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

        <!-- jQuery (must be loaded first) -->
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        
        <!-- DataTables JS (must be loaded after jQuery) -->
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        @stack('scripts')
    </body>
</html>