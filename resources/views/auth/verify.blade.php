@extends('layouts.app')

@section('content')
<div class="container pt-120 pb-120">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('main.auth_verify_title') }}</div>

                <div class="card-body">
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('main.auth_verify_success') }}
                        </div>
                    @endif

                    {{ __('main.auth_verify_check_email') }}
                    {{ __('main.auth_verify_did_not_receive') }},
                    <form class="d-inline" method="POST" action="{{ route('verification.resend', ['locale' => app()->getLocale()]) }}">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('main.auth_verify_request_another') }}</button>.
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection