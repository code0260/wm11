@extends('layouts.admin')

@section('title', 'Edit User: ' . $user->name)

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    :root {
        --brand-red: #A52A2A;
        --card-bg: #ffffff;
        --card-border: #e5e7eb;
        --input-bg: #f9fafb;
        --label-color: #374151;
    }
    .form-card {
        background-color: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 0.75rem;
        padding: 2rem;
        box-shadow: 0 1px 3px 0 rgba(0,0,0,0.05);
        max-width: 800px;
        margin: 0 auto;
    }
    .form-card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--brand-red);
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--card-border);
    }
    .form-card-title i { margin-right: 0.75rem; }
    .form-label { font-weight: 600; color: var(--label-color); }
    .form-control, .form-select {
        background-color: var(--input-bg);
        border-color: var(--card-border);
        padding: .6rem 1rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--brand-red);
        box-shadow: 0 0 0 2px rgba(165, 42, 42, 0.2);
    }
    .primary-submit-btn {
        background-color: var(--brand-red);
        border-color: var(--brand-red);
        color: #fff;
        font-weight: 600;
        padding: 0.6rem 1.5rem;
    }
    .primary-submit-btn:hover { background-color: #842222; border-color: #842222; }
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Edit User</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.users.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Users</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Edit: {{ $user->name }}</div></li>
            </ul>
        </div>

        <div class="form-card">
            <h4 class="form-card-title"><i class="fas fa-user-edit"></i> Edit User Information</h4>
<form method="POST" action="{{ route('admin.users.update', ['locale' => app()->getLocale(), 'user' => $user->id]) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label for="utype" class="form-label">User Role <span class="text-danger">*</span></label>
                    <select class="form-select" id="utype" name="utype" required>
                        <option value="USR" {{ old('utype', $user->utype) === 'USR' ? 'selected' : '' }}>Customer</option>
                        <option value="ADM" {{ old('utype', $user->utype) === 'ADM' ? 'selected' : '' }}>Administrator</option>
                    </select>
                    @error('utype') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- NEW FIELD: Account Expiration Date --}}
                <div class="mb-3">
                    <label for="account_expires_at" class="form-label">Account Expiration Date</label>
<input type="date" class="form-control @error('account_expires_at') is-invalid @enderror" id="account_expires_at" name="account_expires_at" value="{{ old('account_expires_at', $user->account_expires_at instanceof \Carbon\Carbon ? $user->account_expires_at->format('Y-m-d') : ($user->account_expires_at ?? '')) }}">
                    <div class="form-text">This date determines when the account automatically becomes inactive. Set blank to manage only by contracts.</div>
                    @error('account_expires_at') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>


                <div class="mb-3">
                    <label for="password" class="form-label">New Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                    <div class="form-text">Leave this field blank to keep the current password.</div>
                    @error('password') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                </div>
                
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                </div>
{{-- Profile Photo Upload --}}
                <div class="mb-3">
                    <label for="profile_photo" class="form-label">Profile Photo</label>
                    <input type="file" class="form-control @error('profile_photo') is-invalid @enderror" id="profile_photo" name="profile_photo" accept="image/*">
                    <div class="form-text">Upload a new profile photo (Max 2MB, JPG, JPEG, PNG).</div>
                    @error('profile_photo') <span class="text-danger small mt-1">{{ $message }}</span> @enderror
                    @if ($user->profile_photo_path)
                        <div class="mt-3">
                            <p class="form-label">Current Profile Photo:</p>
                            <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Profile Photo" class="img-thumbnail" style="max-width: 150px;">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="remove_photo" name="remove_photo">
                                <label class="form-check-label" for="remove_photo">
                                    Remove current photo
                                </label>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="d-flex justify-content-end border-top pt-4 mt-3">
                    <a href="{{ route('admin.users.index', ['locale' => app()->getLocale()]) }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn primary-submit-btn">
                        <i class="fas fa-save me-1"></i> Update Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection