@extends('layouts.admin')

@section('title', 'Account Settings')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    :root {
        --brand-red: #A52A2A;
        --card-bg: #ffffff;
        --card-border: #e5e7eb;
        --input-bg: #f9fafb;
        --label-color: #374151;
        --subtle-text: #6b7280;
    }
    .settings-card {
        background-color: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 0.75rem;
        padding: 2rem;
        box-shadow: 0 1px 3px 0 rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }
    .card-header-custom {
        padding-bottom: 1rem;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid var(--card-border);
    }
    .card-title-custom {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--label-color);
    }
    .card-subtitle-custom {
        font-size: 0.9rem;
        color: var(--subtle-text);
    }
    .form-label {
        font-weight: 600;
        color: var(--label-color);
    }
    .form-control {
        background-color: var(--input-bg);
        border: 1px solid var(--card-border);
    }
    .form-control:focus {
        border-color: var(--brand-red);
        box-shadow: 0 0 0 2px rgba(165, 42, 42, 0.2);
    }
    .primary-submit-btn {
        background-color: var(--brand-red);
        border-color: var(--brand-red);
        color: #fff;
        font-weight: 600;
        padding: 0.5rem 1.25rem;
    }
    .primary-submit-btn:hover {
        background-color: #842222;
        border-color: #842222;
    }
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Account Settings</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Settings</div></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                {{-- Profile Information Card --}}
                <div class="settings-card">
                    <div class="card-header-custom">
                        <h5 class="card-title-custom">Profile Information</h5>
                        <p class="card-subtitle-custom">Update your account's profile information and email address.</p>
                    </div>
                    @if (session('profile_status'))
                        <div class="alert alert-success">{{ session('profile_status') }}</div>
                    @endif
                    <form method="POST" action="{{ route('admin.settings.account.profile.update', ['locale' => app()->getLocale()]) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                             @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn primary-submit-btn">Save Changes</button>
                        </div>
                    </form>
                </div>

                {{-- Update Password Card --}}
                <div class="settings-card">
                    <div class="card-header-custom">
                        <h5 class="card-title-custom">Update Password</h5>
                        <p class="card-subtitle-custom">Ensure your account is using a long, random password to stay secure.</p>
                    </div>
                     @if (session('password_status'))
                        <div class="alert alert-success">{{ session('password_status') }}</div>
                    @endif
                    <form method="POST" action="{{ route('admin.settings.account.password.update', ['locale' => app()->getLocale()]) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                            @error('current_password') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                            @error('new_password') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn primary-submit-btn">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
