@extends('layouts.admin')

@section('title', 'Create New User Account')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<style>
    :root {
        --brand-red: #A52A2A;
        --brand-red-dark: #842222;
        --form-bg: #ffffff;
        --form-border: #e5e7eb;
        --input-bg: #f9fafb;
        --label-color: #111827;
        --text-muted: #6b7280;
    }

    .form-card {
        background-color: var(--form-bg);
        border: 1px solid var(--form-border);
        border-radius: 0.9rem;
        padding: 2.2rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        max-width: 800px;
        margin: auto;
    }

    .form-card-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--brand-red);
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border-bottom: 1px solid var(--form-border);
        padding-bottom: 0.75rem;
    }

    .form-label {
        font-weight: 600;
        font-size: 1rem;
        color: var(--label-color);
        margin-bottom: 0.4rem;
    }

    .form-control,
    .form-select {
        background-color: var(--input-bg);
        border: 1px solid var(--form-border);
        padding: 0.65rem 1rem;
        border-radius: 0.5rem;
        font-size: 1.05rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--brand-red);
        box-shadow: 0 0 0 3px rgba(165, 42, 42, 0.15);
    }

    .form-text {
        color: var(--text-muted);
        font-size: 0.925rem;
    }

    .primary-submit-btn {
        background-color: var(--brand-red);
        border: none;
        font-weight: 600;
        font-size: 1.05rem;
        padding: 0.65rem 1.5rem;
        border-radius: 0.5rem;
        color: #fff;
        transition: background-color 0.3s ease;
    }

    .primary-submit-btn:hover {
        background-color: var(--brand-red-dark);
        color: #fff;
    }

    .btn-secondary {
        font-size: 1rem;
        padding: 0.65rem 1.5rem;
        border-radius: 0.5rem;
    }

    .text-muted {
        color: var(--text-muted);
    }

    .invalid-feedback,
    .text-danger {
        font-size: 0.875rem;
    }

    .breadcrumbs {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .breadcrumbs a {
        color: var(--text-muted);
        text-decoration: none;
    }

    .breadcrumbs a:hover {
        color: var(--brand-red);
    }
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Create New User</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.users.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Users</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Create User</div></li>
            </ul>
        </div>

        <div class="form-card">
            <h4 class="form-card-title"><i class="fas fa-user-plus"></i> New User Account</h4>
            <p class="text-muted mb-4">The customer will be created with a default role of 'User'. You can add contracts to their account after creation.</p>

<form method="POST" action="{{ route('admin.users.store', ['locale' => app()->getLocale()]) }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

{{-- This goes after the Email Address field div--}}
<div class="mb-3">
    <label for="utype" class="form-label">User Role <span class="text-danger">*</span></label>
    <select class="form-select @error('utype') is-invalid @enderror" id="utype" name="utype" required>
        <option value="USR" selected>Customer</option>
        <option value="ADM">Admin</option>
    </select>
    @error('utype') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
</div>

                {{-- NEW FIELD: Account Expiration Date --}}
                <div class="mb-3">
                    <label for="account_expires_at" class="form-label">Account Expiration Date (Optional)</label>
                    <input type="date" class="form-control @error('account_expires_at') is-invalid @enderror" id="account_expires_at" name="account_expires_at" value="{{ old('account_expires_at') }}">
                    <div class="form-text">Set an initial expiration date for the account. This will be automatically updated by contract end dates.</div>
                    @error('account_expires_at') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>


                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                        @error('password') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                    </div>
                    {{-- THIS IS THE NEW, REQUIRED FIELD --}}
                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="profile_photo" class="form-label">Profile Photo (Optional)</label>
                    <input type="file" class="form-control @error('profile_photo') is-invalid @enderror" id="profile_photo" name="profile_photo" accept="image/*">
                    <div class="form-text">Upload a profile photo (Max 2MB, JPG, JPEG, PNG).</div>
                    @error('profile_photo') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="d-flex justify-content-end border-top pt-4 mt-3">
                    <a href="{{ route('admin.users.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn primary-submit-btn">
                        <i class="fas fa-check-circle me-1"></i> Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection