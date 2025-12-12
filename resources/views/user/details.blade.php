
@push('styles')
<style>
    /* Add this CSS to fix the invisible input fields */
    .form-input {
        display: block;
        width: 100%;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #212529;
        background-color: #f9fafb; /* Sets a visible background */
        background-clip: padding-box;
        border: 1px solid #e5e7eb; /* Adds a visible border */
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        border-radius: 0.5rem; /* Rounded corners */
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    }

    .form-input:focus {
        color: #212529;
        background-color: #fff;
        border-color: #A52A2A; /* Your brand's red color */
        outline: 0;
        box-shadow: 0 0 0 0.25rem rgba(165, 42, 42, 0.2);
    }
    
    /* Ensure other styles from your dashboard apply */
    .customer-dashboard-container .card {
        background-color: white;
        border-radius: 0.75rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.05);
    }
    .btn-primary {
        background-color: #A52A2A;
        border-color: #A52A2A;
        color: #fff;
        font-weight: 600;
        padding: 0.6rem 1.25rem;
        border-radius: 0.375rem;
        transition: background-color 0.2s;
    }
    .btn-primary:hover {
        background-color: #842222;
        border-color: #842222;
    }
</style>
@endpush


@extends('layouts.app')
{{-- This view allows the user to edit their profile and password --}}
@section('content')
<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
        <h2 class="page-title">{{ __('main.user_details_title') }}</h2>
        <div class="row">
            <div class="col-lg-3">
                @include('layouts.partials.account-nav')
            </div>
            <div class="col-lg-9">
                <div class="customer-dashboard-container space-y-6">
                    {{-- Profile Information Card --}}
                    <div class="card p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-1">{{ __('main.user_profile_info_title') }}</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ __('main.user_profile_info_subtitle') }}</p>
                        @if(session('profile_status')) <div class="alert alert-success mb-4">{{ session('profile_status') }}</div> @endif
                        <form method="POST" action="{{ route('user.account.profile.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label for="name" class="block font-semibold text-gray-700 mb-2">{{ __('main.user_full_name') }}</label>
                                <input type="text" id="name" name="name" class="form-input w-full" value="{{ old('name', $user->name) }}">
                                @error('name')<span class="text-danger small mt-1">{{ $message }}</span>@enderror
                            </div>
                            <div class="mb-4">
                                <label for="email" class="block font-semibold text-gray-700 mb-2">{{ __('main.user_email_address') }}</label>
                                <input type="email" id="email" name="email" class="form-input w-full" value="{{ old('email', $user->email) }}">
                                @error('email')<span class="text-danger small mt-1">{{ $message }}</span>@enderror
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="btn-primary">{{ __('main.user_save_changes_btn') }}</button>
                            </div>
                        </form>
                    </div>

                    {{-- Change Password Card --}}
                    <div class="card p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-1">{{ __('main.user_update_password_title') }}</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ __('main.user_update_password_subtitle') }}</p>
                        @if(session('password_status')) <div class="alert alert-success mb-4">{{ session('password_status') }}</div> @endif
                        <form method="POST" action="{{ route('user.account.password.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label for="current_password" class="block font-semibold text-gray-700 mb-2">{{ __('main.user_current_password') }}</label>
                                <input type="password" id="current_password" name="current_password" class="form-input w-full">
                                @error('current_password')<span class="text-danger small mt-1">{{ $message }}</span>@enderror
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label for="new_password" class="block font-semibold text-gray-700 mb-2">{{ __('main.user_new_password') }}</label>
                                    <input type="password" id="new_password" name="new_password" class="form-input w-full">
                                    @error('new_password')<span class="text-danger small mt-1">{{ $message }}</span>@enderror
                                </div>
                                <div class="mb-4">
                                    <label for="new_password_confirmation" class="block font-semibold text-gray-700 mb-2">{{ __('main.user_confirm_new_password') }}</label>
                                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-input w-full">
                                </div>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="btn-primary">{{ __('main.user_update_password_btn') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
