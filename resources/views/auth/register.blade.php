<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $site_setting->site_name ?? 'Marina Trader' }} - Admin Register</title>

        <link rel="icon" href="{{ asset($site_setting->logo) }}" type="image/png">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts & Tailwind CSS (Vite) -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-black text-slate-100 min-h-screen flex items-center justify-center p-6">

        <div class="w-full max-w-lg bg-zinc-900 border border-zinc-800 rounded-2xl shadow-2xl p-8 space-y-6">
            
            <!-- Logo & Brand Header -->
            <div class="text-center space-y-2">
                <div class="flex justify-center mb-4">
                    <img src="{{ asset($site_setting->logo) }}" alt="Logo" class="h-12 w-auto">
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-white">{{ $site_setting->site_name ?? 'Marina Trader' }}</h1>
                <p class="text-sm text-slate-400">Create your new account</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                    @error('name')
                        <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="john.doe@example.com"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                    @error('email')
                        <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Phone Number</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="+1 (555) 234-5678"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                    @error('phone')
                        <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Street Address</label>
                    <input id="address" type="text" name="address" value="{{ old('address') }}" required autocomplete="street-address" placeholder="123 Main Street, Apt 4B"
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                    @error('address')
                        <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- City, State & Zipcode Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <!-- City -->
                    <div>
                        <label for="city" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">City</label>
                        <input id="city" type="text" name="city" value="{{ old('city') }}" required autocomplete="address-level2" placeholder="New York"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                        @error('city')
                            <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- State -->
                    <div>
                        <label for="state" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">State</label>
                        <input id="state" type="text" name="state" value="{{ old('state') }}" required autocomplete="address-level1" placeholder="NY"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                        @error('state')
                            <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Zipcode -->
                    <div>
                        <label for="zipcode" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Zip Code</label>
                        <input id="zipcode" type="text" name="zipcode" value="{{ old('zipcode') }}" required autocomplete="postal-code" placeholder="10001"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                        @error('zipcode')
                            <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Type -->
                <div>
                    <label for="type" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Register as a Student or Customer</label>
                    <select name="type" required class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm">
                        <option value="student">Student</option>
                        <option value="customer">Customer</option>
                    </select>
                    @error('type')
                        <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password with Eye Toggle -->
                <div>
                    <label for="password" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Password</label>
                    <div style="position: relative; width: 100%;">
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                            style="padding-right: 2.5rem;"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                        <button type="button" onclick="toggleFieldPassword('password', 'togglePasswordIcon')" aria-label="Toggle password visibility"
                            style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); background: transparent; border: none; cursor: pointer;"
                            class="text-slate-500 hover:text-slate-300 transition focus:outline-none">
                            <i id="togglePasswordIcon" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm Password with Eye Toggle -->
                <div>
                    <label for="password_confirmation" class="block text-slate-300 text-sm font-semibold mb-1.5 text-left">Confirm Password</label>
                    <div style="position: relative; width: 100%;">
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                            style="padding-right: 2.5rem;"
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg py-2.5 px-3 text-white text-sm focus:outline-none focus:border-indigo-500 transition">
                        <button type="button" onclick="toggleFieldPassword('password_confirmation', 'toggleConfirmPasswordIcon')" aria-label="Toggle confirm password visibility"
                            style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); background: transparent; border: none; cursor: pointer;"
                            class="text-slate-500 hover:text-slate-300 transition focus:outline-none">
                            <i id="toggleConfirmPasswordIcon" class="fa-solid fa-eye text-sm"></i>
                        </button>
                    </div>
                    @error('password_confirmation')
                        <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Submit Button & Login Link -->
                <div class="pt-2 space-y-4">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 shadow-sm text-sm">
                        Register
                    </button>

                    <div class="text-center text-sm text-slate-400">
                        Already registered? 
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

        <script>
            function toggleFieldPassword(inputId, iconId) {
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
        </script>

    </body>
</html>