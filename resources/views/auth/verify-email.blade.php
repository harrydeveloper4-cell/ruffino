<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $site_setting->site_name ?? 'Marina Trader' }} - Email Verification</title>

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
                <p class="text-sm text-slate-400">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.</p>
            </div>

            <!-- Session Status Message -->
            @if (session('status') == 'verification-link-sent')
                <div class="text-sm font-medium text-emerald-400 bg-emerald-950/50 border border-emerald-800 p-3 rounded-lg text-center">
                    A new verification link has been sent to the email address you provided during registration.
                </div>
            @endif

            <!-- Actions -->
            <div class="space-y-4 pt-2">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 shadow-sm text-sm">
                        Resend Verification Email
                    </button>
                </form>

                <div class="flex items-center justify-between pt-2 border-t border-zinc-800">
                    <span class="text-xs text-slate-500">Need to switch accounts?</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-400 hover:text-red-300 font-semibold transition">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>

            <div class="text-center pt-4 border-t border-zinc-800 text-xs text-slate-500">
                &copy; {{ date('Y') }} {{ $site_setting->site_name ?? 'Marina Trader' }}. All rights reserved.
            </div>
        </div>

    </body>
</html>