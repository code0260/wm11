@extends('layouts.app')
{{-- This view lists all contracts for a user --}}
@section('content')
<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
        <h2 class="page-title">{{ __('main.user_contracts_title') }}</h2>
        <div class="row">
            <div class="col-lg-3">
                @include('layouts.partials.account-nav') 
            </div>
            <div class="col-lg-9">
                <div class="customer-dashboard-container space-y-6">
                    @forelse ($contracts as $contract)
                        <div class="card p-6">
                            <div class="flex flex-wrap justify-between items-start gap-4">
                                <div>
<h3 class="text-xl font-bold text-gray-900">{{ $contract->product->name ?? $contract->external_product_name ?? 'Contract Details' }}</h3>                                    <p class="text-sm text-gray-500">{{ __('main.user_contract_no') }}: {{ $contract->contract_number }}</p>
                                </div>
                                @php
                                    $isExpired = now()->gt(\Carbon\Carbon::parse($contract->warranty_end_date));
                                    $warrantyDaysRemaining = now()->diffInDays(\Carbon\Carbon::parse($contract->warranty_end_date), false);
                                @endphp
                                @if($isExpired)
                                    <span class="badge badge-red"><i class="fa-solid fa-times-circle mr-2"></i>{{ __('main.user_status_expired') }}</span>
                                @elseif($warrantyDaysRemaining <= 30)
                                    <span class="badge badge-yellow"><i class="fa-solid fa-hourglass-half mr-2"></i>{{ __('main.user_status_expiring') }}</span>
                                @else
                                    <span class="badge badge-green"><i class="fa-solid fa-check mr-2"></i>{{ __('main.user_status_active') }}</span>
                                @endif
                            </div>
                            <hr class="my-4">
                            <div class="mt-4 flex justify-end">
    <a href="{{ route('user.index', ['locale' => app()->getLocale(), 'contract' => $contract->id]) }}" class="btn-primary text-sm">
        View on Dashboard <i class="fa-solid fa-arrow-right ml-2"></i>
    </a>
</div>
                          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
    <div>
        <p class="text-gray-500">Elevator Condition</p>
        <p class="font-semibold text-gray-800">{{ $contract->elevator_condition ?? 'N/A' }}</p>
    </div>
    <div>
        <p class="text-gray-500">Warranty Type</p>
         <p class="font-semibold text-gray-800">{{ $contract->warranty_type ?? 'N/A' }}</p>
    </div>
    <div>
        <p class="text-gray-500">Warranty End Date</p>
        <p class="font-semibold text-gray-800">
            @if($contract->warranty_end_date)
                {{ \Carbon\Carbon::parse($contract->warranty_end_date)->format('F d, Y') }}
            @else
                N/A (Maintenance Contract)
            @endif
        </p>
    </div>
</div>
                        </div>
                    @empty
                        <div class="card text-center p-10">
                            <i class="fa-solid fa-file-circle-question text-4xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-800">{{ __('main.user_no_contracts_title') }}</h3>
                            <p class="text-gray-500 mt-2">{{ __('main.user_no_contracts_subtitle') }}</p>
                        </div>
                    @endforelse
                    <div class="mt-6">
                        {{ $contracts->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
