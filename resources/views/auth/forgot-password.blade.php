<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $site_setting->site_name ?? 'Marina Trader' }} - Forgot Password</title>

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
                <p class="text-sm text-slate-400">Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="text-sm font-medium text-emerald-400 bg-emerald-950/50 border border-emerald-800 p-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                    @error('email')
                        <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button & Back to Login -->
                <div class="pt-2 space-y-4">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 shadow-sm text-sm">
                        Email Password Reset Link
                    </button>

                    <div class="text-center text-sm text-slate-400">
                        Remember your password? 
                        <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold transition">
                            Log in
                        </a>
                    </div>
                </div>
            </form>

            <div class="text-center pt-4 border-t border-zinc-800 text-xs text-slate-500">
                &copy; {{ date('Y') }} {{ $site_setting->site_name ?? 'Marina Trader' }}. All rights reserved.
            </div>
        </div>

    </body>
</html>