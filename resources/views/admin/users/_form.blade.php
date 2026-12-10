@php($roles = ['instructor', 'student', 'customer'])

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <!-- Name -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Full Name <span class="text-rose-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Email -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Email Address <span class="text-rose-500">*</span></label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Password -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
            Password @if(!$user)<span class="text-rose-500">*</span>@endif
        </label>
        <input type="password" name="password" {{ $user ? '' : 'required' }} autocomplete="new-password"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @if($user)
            <p class="text-xs text-slate-400 mt-1">Leave blank to keep the current password.</p>
        @endif
        @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Confirm Password -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Confirm Password</label>
        <input type="password" name="password_confirmation" autocomplete="new-password"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
    </div>

    <!-- Phone -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('phone')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Role -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Role <span class="text-rose-500">*</span></label>
        <select name="role" required
                class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
            @foreach($roles as $role)
                <option value="{{ $role }}" @selected(old('role', $user->role ?? 'customer') === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
        @error('role')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Address -->
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Address</label>
        <input type="text" name="address" value="{{ old('address', $user->address ?? '') }}"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('address')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- City -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">City</label>
        <input type="text" name="city" value="{{ old('city', $user->city ?? '') }}"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('city')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- State -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">State</label>
        <input type="text" name="state" value="{{ old('state', $user->state ?? '') }}"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('state')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Zipcode -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Zip Code</label>
        <input type="text" name="zipcode" value="{{ old('zipcode', $user->zipcode ?? '') }}"
               class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
        @error('zipcode')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>

    <!-- Status -->
    <div class="flex items-center pt-5">
        <input type="hidden" name="status" value="0">
        <input type="checkbox" id="status" name="status" value="1" @checked(old('status', $user->status ?? true))
               class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
        <label for="status" class="ml-2 text-sm font-medium text-slate-700">Active Account</label>
        @error('status')<p class="text-xs text-rose-600 mt-1 ml-2">{{ $message }}</p>@enderror
    </div>
</div>
