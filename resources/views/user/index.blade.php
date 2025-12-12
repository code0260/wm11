@extends('layouts.app')

@push('styles')
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
       <link rel="stylesheet" href="{{ asset('assets/css/user-index.css') }}">

@endpush

@section('content')
<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
        <h2 class="page-title">{{ __('main.user_dashboard_title') }}</h2>
        <div class="row">
            <div class="col-lg-3">
              @include('layouts.partials.account-nav')
            </div>
            <div class="col-lg-9">
                <div class="customer-dashboard-container">
                    {{-- Contract Selector Dropdown --}}
@if ($allContracts->count() > 1)
<div class="card p-4 mb-6 contract-selector-card">
            <div class="flex items-center justify-between">
            <label for="contract_selector" class="font-semibold text-gray-700">Currently Viewing:</label>
            <select id="contract_selector" class="form-select w-full md:w-1/2" onchange="window.location = this.value;">
                @foreach ($allContracts as $c)
                    <option value="{{ route('user.index', ['locale' => app()->getLocale(), 'contract' => $c->id]) }}" 
                            {{ $contract && $contract->id == $c->id ? 'selected' : '' }}>
                        Contract #{{ $c->contract_number }} ({{ $c->product->name ?? $c->external_product_name }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>
@endif
                    @if ($contract)
                        @php
                            $warrantyDaysRemaining = now()->diffInDays(\Carbon\Carbon::parse($contract->warranty_end_date), false);
                        @endphp
                        
                        <div class="space-y-4 mb-6">
                            @if($warrantyDaysRemaining <= 30 && $warrantyDaysRemaining >= 0)
                                <div class="alert-box alert-brand flex items-center gap-4">
                                    <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                                    <div>
                                        <p class="font-bold">{{ __('main.user_warranty_expiring_soon') }}</p>
                                        <p class="text-sm">{!! __('main.user_warranty_expiring_soon_desc', ['url' => route('home.contact')]) !!}</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                      <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                            <div class="xl:col-span-1 space-y-6">
                                <div class="card p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-3"><i class="fa-solid fa-user text-gray-400"></i>{{ __('main.user_customer_info_title') }}</h3>
                                    <div class="mt-4 space-y-3 text-sm text-gray-700">
                                        <p><strong>{{ __('main.user_full_name') }}:</strong> {{ $user->name }}</p>
                                        <p><strong>{{ __('main.user_contract_no') }}:</strong> {{ $contract->contract_number }}</p>
                                        <p><strong>{{ __('main.footer_email') }}:</strong> {{ $user->email }}</p>
                                    </div>
                                </div>
 <div class="card p-6">
    <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-3">
        <i class="fa-solid fa-elevator text-gray-400"></i>Elevator Details
    </h3>
    <div class="mt-4 space-y-3 text-sm text-gray-700">
        {{-- يعرض اسم المنتج الداخلي أو الخارجي بناءً على المتوفر --}}
        <p><strong>Type:</strong> {{ $contract->product->name ?? $contract->external_product_name ?? 'N/A' }}</p>
        
        {{-- يعرض الحقول الجديدة فقط إذا كانت تحتوي على بيانات --}}
        @if($contract->motor_type)
            <p><strong>Motor Type:</strong> {{ $contract->motor_type ?? 'N/A' }}</p>
        @endif
        
        @if($contract->control_panel)
            <p><strong>Control Panel:</strong> {{ $contract->control_panel ?? 'N/A'}}</p>
        @endif
        
        @if($contract->elevator_condition)
            <p><strong>Condition:</strong> {{ $contract->elevator_condition ?? 'N/A'}}</p>
        @endif
    </div>
</div>
                            </div>

                         <div class="xl:col-span-1">
    <div class="card p-6 h-full">

        @if ($contract->contract_type === 'warranty' && $contract->warranty_end_date)
            {{-- Warranty Contract View --}}
            <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-3">
                <i class="fa-solid fa-shield-halved text-gray-400"></i>{{ __('main.user_card_title_warranty') }}
            </h3>
            @php
                // This logic remains the same
                $endDate = \Carbon\Carbon::parse($contract->warranty_end_date);
                $now = now();
                $isExpired = $now->gt($endDate);
                $formattedRemaining = '';
                if ($isExpired) {
                    $formattedRemaining = __('main.user_status_expired');
                } else {
                    $diff = $now->diff($endDate);
                    $parts = [];
                    if ($diff->y > 0) { $parts[] = $diff->y . __('main.user_time_year_short'); }
                    if ($diff->m > 0) { $parts[] = $diff->m . __('main.user_time_month_short'); }
                    if ($diff->d > 0) { $parts[] = $diff->d . __('main.user_time_day_short'); }
                    if (empty($parts)) {
                        $formattedRemaining = __('main.user_time_today');
                    } else {
                        $formattedRemaining = implode(' ', $parts);
                    }
                }
            @endphp
            <div class="mt-6 flex flex-col items-center text-center">
               <div class="mb-2">
                    @if($isExpired)
                        <span class="badge badge-red"><i class="fa-solid fa-times-circle mr-2"></i>{{ __('main.user_status_expired') }}</span>
                    @elseif(!$isExpired && $now->diffInDays($endDate) <= 30)
                        <span class="badge badge-yellow"><i class="fa-solid fa-hourglass-half mr-2"></i>{{ __('main.user_status_expiring') }}</span>
                    @else
                        <span class="badge badge-green"><i class="fa-solid fa-check mr-2"></i>{{ __('main.user_status_active') }}</span>
                    @endif
                </div>
                <p class="text-4xl font-bold text-gray-800">{{ $formattedRemaining }}</p>
                <p class="text-gray-500 mb-4">{{ __('main.user_time_remaining') }}</p>
            </div>
            <div class="mt-6 border-t border-gray-200 pt-4 space-y-3 text-sm text-gray-700">
                <p><strong>{{ __('main.user_warranty_type') }}:</strong> {{ $contract->warranty_type }}</p>
                <p><strong>{{ __('main.user_end_date') }}:</strong> {{ $endDate->format('Y-m-d') }}</p>
            </div>

        @else
            {{-- Maintenance Contract View --}}
            <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-3">
                <i class="fa-solid fa-wrench text-gray-400"></i>{{ __('main.user_card_title_maintenance') }}
            </h3>
             <div class="mt-6 flex flex-col items-center text-center">
               <div class="mb-2">
                    <span class="badge badge-green"><i class="fa-solid fa-check mr-2"></i>{{ __('main.user_status_active') }}</span>
                </div>
                <p class="text-2xl font-bold text-gray-800 mt-4">{{ __('main.user_maintenance_service_title') }}</p>
                <p class="text-gray-500 mb-4">{{ __('main.user_maintenance_service_desc') }}</p>
            </div>
            <div class="mt-6 border-t border-gray-200 pt-4 space-y-3 text-sm text-gray-700">
                <p><strong>{{ __('main.user_contract_type') }}:</strong> {{ __('main.user_maintenance_service_title') }}</p>
                <p><strong>{{ __('main.user_annual_visits') }}:</strong> {{ $contract->number_of_scheduled_maintenances }}</p>
            </div>
        @endif

    </div>
</div>
                            
                            <div class="xl:col-span-1 space-y-6">
                                <div class="card p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-3"><i class="fa-solid fa-life-ring text-gray-400"></i>{{ __('main.user_assistance_title') }}</h3>
                                    <p class="mt-2 text-sm text-gray-600">{{ __('main.user_assistance_subtitle') }}</p>
                                    <div class="mt-4 flex flex-col space-y-3">
                                        <a href="tel:1-800-555-1234" class="w-full text-left py-2 px-4 rounded-lg flex items-center gap-3 transition-colors btn-secondary text-sm">
                                            <i class="fa-solid fa-phone w-5 text-center"></i>{{ __('main.user_assistance_call_btn') }}
                                        </a>
                                        <a href="mailto:support@yourelevator.com" class="w-full text-left py-2 px-4 rounded-lg flex items-center gap-3 transition-colors btn-secondary text-sm">
                                            <i class="fa-solid fa-envelope w-5 text-center"></i>{{ __('main.user_assistance_email_btn') }}
                                        </a>
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#maintenanceRequestModal" class="w-full text-left py-2 px-4 rounded-lg flex items-center gap-3 transition-colors btn-primary text-sm">
                                            <i class="fa-solid fa-wrench w-5 text-center"></i>{{ __('main.user_assistance_request_btn') }}
                                        </a>
                                    </div>
                                </div>
                                <div class="card p-6">
                                    <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-3">
                                        <i class="fa-solid fa-calendar-check text-gray-400"></i>{{ __('main.user_scheduled_title') }}
                                    </h3>
                                    @if ($contract && $contract->number_of_scheduled_maintenances > 0)
                                        @php
                                            $totalScheduled = $contract->number_of_scheduled_maintenances;
                                            $completedScheduled = $contract->getCompletedScheduledMaintenancesCount();
                                            $remainingScheduled = $totalScheduled - $completedScheduled;
                                        @endphp
                                        <div class="mt-4 text-sm text-gray-700">
                                            <p><strong>{{ __('main.user_scheduled_total') }}:</strong> {{ $totalScheduled }} {{ __('main.user_visits') }}</p>
                                            <p><strong>{{ __('main.user_scheduled_completed') }}:</strong> {{ $completedScheduled }}</p>
                                            <p><strong>{{ __('main.user_scheduled_remaining') }}:</strong> {{ $remainingScheduled }}</p>

                                            <div class="maintenance-indicator">
                                                @for ($i = 0; $i < $totalScheduled; $i++)
                                                    <div class="maintenance-circle {{ $i < $completedScheduled ? 'filled' : '' }}"></div>
                                                @endfor
                                            </div>
                                        </div>
                                    @else
                                        <p class="mt-4 text-sm text-gray-600">{{ __('main.user_no_scheduled_visits') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="card text-center p-10">
                            <i class="fa-solid fa-file-circle-question text-4xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-800">{{ __('main.user_no_contract_title') }}</h3>
                            <p class="text-gray-500 mt-2">{{ __('main.user_no_contract_subtitle') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</main>

{{-- Maintenance Request Modal --}}
<div class="modal fade" id="maintenanceRequestModal" tabindex="-1" aria-labelledby="maintenanceRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="maintenanceRequestModalLabel">{{ __('main.user_modal_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('user.maintenance.request.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-secondary mb-3">{{ __('main.user_modal_subtitle') }}</p>
                    <div class="form-group">
                        <textarea name="problem_description" class="form-control" rows="5" placeholder="{{ __('main.user_modal_placeholder') }}" required minlength="10"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('main.user_modal_cancel_btn') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('main.user_modal_submit_btn') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- ApexCharts Script Library --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    // This function will be called by the "Accept" button
    function confirmAppointment(appointmentId) {
        const actionCell = document.getElementById(`action-buttons-${appointmentId}`);
        const statusBadge = document.getElementById(`status-badge-${appointmentId}`);

        // Show loading state
        actionCell.innerHTML = `<span class="text-xs italic">Confirming...</span>`;

        fetch(`/user/maintenance-appointments/${appointmentId}/confirm`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI on success
                actionCell.innerHTML = `<span class="text-xs italic text-green-600">Accepted!</span>`;
                statusBadge.className = 'badge badge-green';
                statusBadge.innerHTML = 'Confirmed by Customer';
            } else {
                actionCell.innerHTML = `<span class="text-xs italic text-red-600">Failed</span>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            actionCell.innerHTML = `<span class="text-xs italic text-red-600">Error</span>`;
        });
    }

    // Run scripts after the page content has fully loaded
    document.addEventListener("DOMContentLoaded", function() {

        // Chart 1: Maintenance History (Bar Chart)
        if (document.querySelector("#maintenance-history-chart") && typeof @json($maintenanceCounts) !== 'undefined') {
            var options = {
              series: [{ name: 'Maintenance Visits', data: @json($maintenanceCounts) }],
              chart: { height: 250, type: 'bar', toolbar: { show: false }, foreColor: '#6b7280' },
              plotOptions: { bar: { borderRadius: 6, columnWidth: '50%', dataLabels: { position: 'top' } } },
              dataLabels: { enabled: true, formatter: function (val) { return val > 0 ? val : ''; }, offsetY: -20, style: { fontSize: '12px', colors: ["#304758"] } },
              xaxis: { categories: @json($monthLabels), position: 'bottom', axisBorder: { show: false }, axisTicks: { show: false }, crosshairs: { fill: { type: 'gradient', gradient: { colorFrom: '#D8E3F0', colorTo: '#BED1E6', stops: [0, 100], opacityFrom: 0.4, opacityTo: 0.5, } } }, tooltip: { enabled: true } },
              yaxis: { axisBorder: { show: false }, axisTicks: { show: false }, labels: { show: true, formatter: function (val) { return val.toFixed(0); } } },
              grid: { borderColor: 'var(--brand-border)', strokeDashArray: 4, yaxis: { lines: { show: true } }, xaxis: { lines: { show: false } } },
              colors: ['var(--brand-red)'],
              tooltip: { theme: 'light', y: { formatter: function (val) { return val + " visit(s)"; } } }
            };
            var chart = new ApexCharts(document.querySelector("#maintenance-history-chart"), options);
            chart.render();
        }

        // Live Countdown Timer for Next Appointment
        const countdownTimer = document.getElementById('countdown-timer');
        if (countdownTimer) {
            const targetDate = new Date(countdownTimer.dataset.date).getTime();
            const countdownFunction = setInterval(function() {
                const now = new Date().getTime();
                const distance = targetDate - now;

                if (distance < 0) {
                    clearInterval(countdownFunction); return;
                }
                
                document.getElementById('countdown-days').innerHTML = Math.floor(distance / (1000 * 60 * 60 * 24));
                document.getElementById('countdown-hours').innerHTML = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                document.getElementById('countdown-minutes').innerHTML = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                document.getElementById('countdown-seconds').innerHTML = Math.floor((distance % (1000 * 60)) / 1000);

            }, 1000);
        }
    });
</script>
@endpush
