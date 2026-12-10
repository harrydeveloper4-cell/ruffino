@extends('layouts.app')

@section('content')

<section class="about-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10">
                <h1 class="about-banner-title">My Profile</h1>
                <p class="text-white-50 mb-0">Update your personal information and account password.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-page-inner">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-8">
                @if(session('status') === 'profile-updated')
                    <div class="alert alert-success rounded-4">Your profile information has been updated.</div>
                @endif
                @if(session('status') === 'password-updated')
                    <div class="alert alert-success rounded-4">Your password has been updated.</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger rounded-4">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Profile Information -->
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light mb-4">
                    <h5 class="fw-bold mb-1" style="color:var(--primary-navy); font-size:1.05rem;">Profile Information</h5>
                    <p class="text-secondary small mb-4">Update your account's profile information and email address.</p>

                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-semibold text-secondary">Name</label>
                                <input id="name" name="name" type="text" class="form-control rounded-3" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-semibold text-secondary">Email</label>
                                <input id="email" name="email" type="email" class="form-control rounded-3" value="{{ old('email', $user->email) }}" required autocomplete="username">
                                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label small fw-semibold text-secondary">Phone</label>
                                <input id="phone" name="phone" type="text" class="form-control rounded-3" value="{{ old('phone', $user->phone) }}" autocomplete="tel">
                                @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="city" class="form-label small fw-semibold text-secondary">City</label>
                                <input id="city" name="city" type="text" class="form-control rounded-3" value="{{ old('city', $user->city) }}">
                                @error('city')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label small fw-semibold text-secondary">Address</label>
                                <input id="address" name="address" type="text" class="form-control rounded-3" value="{{ old('address', $user->address) }}">
                                @error('address')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="state" class="form-label small fw-semibold text-secondary">State</label>
                                <input id="state" name="state" type="text" class="form-control rounded-3" value="{{ old('state', $user->state) }}">
                                @error('state')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="zipcode" class="form-label small fw-semibold text-secondary">Zip Code</label>
                                <input id="zipcode" name="zipcode" type="text" class="form-control rounded-3" value="{{ old('zipcode', $user->zipcode) }}">
                                @error('zipcode')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary-custom px-4 py-2">Save</button>
                        </div>
                    </form>
                </div>

                <!-- Update Password -->
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light">
                    <h5 class="fw-bold mb-1" style="color:var(--primary-navy); font-size:1.05rem;">Update Password</h5>
                    <p class="text-secondary small mb-4">Ensure your account is using a long, random password to stay secure.</p>

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="current_password" class="form-label small fw-semibold text-secondary">Current Password</label>
                                <input id="current_password" name="current_password" type="password" class="form-control rounded-3" autocomplete="current-password">
                                @error('current_password', 'updatePassword')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label small fw-semibold text-secondary">New Password</label>
                                <input id="password" name="password" type="password" class="form-control rounded-3" autocomplete="new-password">
                                @error('password', 'updatePassword')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label small fw-semibold text-secondary">Confirm Password</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" class="form-control rounded-3" autocomplete="new-password">
                                @error('password_confirmation', 'updatePassword')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary-custom px-4 py-2">Save</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Profile Summary -->
            <div class="col-lg-4">
                <div class="p-4 bg-white rounded-4 shadow-sm border border-light h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-primary-subtle text-primary-emphasis d-flex align-items-center justify-content-center fw-bold" style="width:56px;height:56px;font-size:1.25rem;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="fw-bold text-truncate" style="color:var(--primary-navy);">{{ $user->name }}</div>
                            <div class="small text-secondary text-truncate">{{ $user->email }}</div>
                        </div>
                    </div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis border border-primary-subtle">{{ ucfirst($user->role) }}</span>
                    <hr class="my-3">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm w-100 rounded-pill">Back to Dashboard</a>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
