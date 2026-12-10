<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $site_setting->site_name ?? 'Marina Trader' }} - Reset Password</title>

        <link rel="icon" href="{{ asset($site_setting->logo) }}" type="image/png">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts & Tailwind CSS (Vite) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-black text-slate-100 min-h-screen flex items-center justify-center p-6">

        <div class="w-full max-w-md bg-zinc-900 border border-zinc-800 rounded-2xl shadow-2xl p-8 space-y-6">
            
            <!-- Logo & Brand Header -->
            <div class="text-center space-y-2">
                <div class="flex justify-center mb-4">
                    <img src="{{ asset($site_setting->logo) }}" alt="Logo" class="h-12 w-auto">
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-white">{{ $site_setting->site_name ?? 'Marina Trader' }}</h1>
                <p class="text-sm text-slate-400">Please enter your new password below.</p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" 
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                    @error('email')
                        <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">New Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" 
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                    @error('password')
                        <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                    @error('password_confirmation')
                        <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 shadow-sm text-sm">
                        Reset Password
                    </button>
                </div>
            </form>

            <div class="text-center pt-4 border-t border-zinc-800 text-xs text-slate-500">
                &copy; {{ date('Y') }} {{ $site_setting->site_name ?? 'Marina Trader' }}. All rights reserved.
            </div>
        </div>

    </body>
</html>