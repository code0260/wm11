@extends('layouts.admin')

@section('content')

{{-- Custom Styles for the New Light-Themed Dashboard --}}
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
       <link rel="stylesheet" href="{{ asset('assets/css/admin-index.css') }}">

@endpush


<div class="main-content-inner">
    <div class="main-content-wrap">
        
        <!-- Key Performance Indicators (KPIs) with Real Data -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="dashboard-kpi-card">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon me-3">
                            <i class="icon-file-text"></i>
                        </div>
                        <div>
                            <div class="kpi-title">Active Contracts</div>
                            <div class="kpi-value">{{ $activeContracts }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                 <div class="dashboard-kpi-card">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon me-3">
                            <i class="icon-help-circle"></i>
                        </div>
                        <div>
                            <div class="kpi-title">New Quote Requests</div>
                            <div class="kpi-value">{{ $newQuoteRequests }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                 <div class="dashboard-kpi-card">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon me-3">
                            <i class="icon-tool"></i>
                        </div>
                        <div>
                            <div class="kpi-title">Upcoming Maintenance</div>
                            <div class="kpi-value">{{ $upcomingMaintenance }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                 <div class="dashboard-kpi-card">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon me-3">
                            <i class="icon-shield"></i>
                        </div>
                        <div>
                            <div class="kpi-title">Warranties Expiring</div>
                            <div class="kpi-value">{{ $expiringWarranties }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
 <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="dashboard-kpi-card">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon me-3">
                            <i class="icon-box"></i> </div>
                        <div>
                            <div class="kpi-title">Total Products</div>
                            <div class="kpi-value">{{ $totalProducts }}</div>
                        </div>
                    </div> 
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                 <div class="dashboard-kpi-card">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon me-3">
                            <i class="icon-layers"></i> </div>
                        <div>
                            <div class="kpi-title">Total Categories</div>
                            <div class="kpi-value">{{ $totalCategories }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                 <div class="dashboard-kpi-card">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon me-3">
                            <i class="icon-tag"></i> </div>
                        <div>
                            <div class="kpi-title">Total Make</div>
                            <div class="kpi-value">{{ $totalBrands }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                 <div class="dashboard-kpi-card">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon me-3">
                            <i class="icon-users"></i> </div>
                        <div>
                            <div class="kpi-title">Total Users</div>
                            <div class="kpi-value">{{ $totalUsers }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Charts Section -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-4">
                <div class="dashboard-chart-card">
                    <h5 class="chart-title mb-3">Website Visits (Last 30 Days)</h5>
                    <div id="website-visits-chart"></div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="dashboard-chart-card">
                    <h5 class="chart-title mb-3">Contract Status</h5>
                    <div id="contract-status-chart"></div>
                </div>
            </div>
        </div>
  {{-- ===================================================================== --}}
        {{-- == ADD THIS ENTIRE NEW SECTION FOR THE MAINTENANCE CHART & TABLE    == --}}
       {{-- ===================================================================== --}}
        {{-- == NEW, UPGRADED WIDGET with Live Countdown & Redesigned List      == --}}
        {{-- ===================================================================== --}}
       
         {{-- ===================================================================== --}}
        {{-- START: NEW SCHEDULED MAINTENANCE WIDGET --}}
        {{-- ===================================================================== --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="dashboard-chart-card">
                    <div class="row">
                        <div class="col-lg-6 border-end border-light mb-4 mb-lg-0">
                            <h5 class="chart-title mb-3">
                                <i class="icon-calendar text-primary me-2"></i>Scheduled Services Forecast
                            </h5>
                            <div id="scheduled-maintenance-chart"></div>
                        </div>

                        <div class="col-lg-6">
                            <h5 class="chart-title mb-3">
                                <i class="icon-clock text-primary me-2"></i>Upcoming Visits
                            </h5>
                            <div class="task-list scheduled-list">
                                @forelse ($sortedMaintenances as $maintenance)
                                    <div class="task-item">
                                        <div class="d-flex align-items-center">
                                            <div class="table-avatar-sm me-3" style="background-color: #e2e8f0; color: #4a5568;">
                                                {{ strtoupper(substr($maintenance['customer_name'], 0, 1)) }}
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-semibold text-dark">{{ $maintenance['customer_name'] }}</div>
                                                <div class="text-muted small">Contract #{{ $maintenance['contract_number'] }}</div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold text-dark">{{ $maintenance['next_date']->format('M d, Y') }}</div>
                                      {{-- Replace with this new, smarter logic --}}
@php
    $daysRemaining = $maintenance['days_remaining'];
    $hoursRemaining = $maintenance['hours_remaining'];
@endphp

@if ($daysRemaining < 0)
    <span class="badge bg-dark">Overdue</span>
@elseif ($daysRemaining < 1)
<span class="badge bg-danger">Due in {{ round($hoursRemaining) }} hours</span>@else
    <span class="badge {{ $daysRemaining <= 7 ? 'bg-warning text-dark' : 'bg-light text-dark' }}">
        Due in {{ round($daysRemaining) }} days
    </span>
@endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-5 text-muted">
                                        <i class="fas fa-check-circle fs-2 text-success"></i>
                                        <p class="mt-2">No scheduled maintenance in the near future.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- ===================================================================== --}}
        {{-- END: NEW WIDGET --}}
        {{-- ===================================================================== --}}
       
        <div class="row mb-4">
            <div class="col-12">
                <div class="dashboard-chart-card">
                    <div class="row">
                        {{-- LIVE COUNTDOWN "CLOCK" --}}
                        <div class="col-lg-5 border-end border-light">
                            <h5 class="chart-title mb-3">Next Scheduled Visit</h5>
                            @if($nextAppointment)
                                <div id="countdown-timer" data-date="{{ $nextAppointment->appointment_date->toIso8601String() }}">
                                    <p class="mb-2 text-muted">For customer: <strong class="text-dark">{{ $nextAppointment->contract->user->name }}</strong></p>
                                    <div class="countdown-grid">
                                        <div class="countdown-item">
                                            <div class="countdown-value" id="countdown-days">0</div>
                                            <div class="countdown-label">Days</div>
                                        </div>
                                        <div class="countdown-item">
                                            <div class="countdown-value" id="countdown-hours">0</div>
                                            <div class="countdown-label">Hours</div>
                                        </div>
                                        <div class="countdown-item">
                                            <div class="countdown-value" id="countdown-minutes">0</div>
                                            <div class="countdown-label">Mins</div>
                                        </div>
                                        <div class="countdown-item">
                                            <div class="countdown-value" id="countdown-seconds">0</div>
                                            <div class="countdown-label">Secs</div>
                                        </div>
                                    </div>
                                    <p class="small text-muted mt-3 text-center">Scheduled for: {{ \Carbon\Carbon::parse($nextAppointment->appointment_date)->format('l, F d, Y \a\t h:i A') }}</p>
                                </div>
                            @else
                                <div class="d-flex flex-column justify-content-center align-items-center h-100 text-center py-5">
                                     <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                                     <p class="mt-3 mb-0 text-muted">No upcoming appointments scheduled.</p>
                                </div>
                            @endif
                        </div>

                        {{-- NEW REQUESTS "TASK LIST" --}}
                        <div class="col-lg-7">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="chart-title mb-0">
                                    <i class="icon-alert-triangle text-warning me-2"></i>New Maintenance Requests
                                    @if($pendingMaintenanceCount > 0)
                                        <span class="badge bg-danger ms-2">{{ $pendingMaintenanceCount }}</span>
                                    @endif
                                </h5>
                                <a href="{{ route('admin.maintenance-appointments.index') }}" class="table-action-btn">
                                    View All
                                </a>
                            </div>

                            <div class="task-list">
                                @forelse ($recentMaintenanceRequests as $request)
                                    <div class="task-item">
                                        <div class="d-flex align-items-center">
                                            <div class="table-avatar me-3">
                                                {{ strtoupper(substr($request->contract->user->name, 0, 1)) }}
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-semibold text-dark">{{ $request->contract->user->name }}</div>
                                                <div class="text-muted small"><em>{{ Str::limit($request->problem_description, 60) }}</em></div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="text-muted small me-3">{{ $request->created_at->diffForHumans() }}</div>
                                            <a href="{{ route('admin.maintenance-appointments.edit', $request->id) }}" class="table-action-btn">
                                                Manage
                                            </a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-5 text-muted">
                                        You're all caught up!
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- ===================================================================== --}}
        {{-- == END OF NEW WIDGET                                               == --}}
        {{-- ===================================================================== --}}

<!-- Recent Activity Table -->
<div class="row">
    <div class="col-12">
        <div class="dashboard-chart-card shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="chart-title mb-0">🗂️ Recent Quote Requests</h5>
                <a href="{{ route('admin.contacts', ['locale' => app()->getLocale()]) }}" class="btn btn-sm custom-red-outline table-action-btn">
                    View All
                </a>
            </div>

      {{-- ... inside the Recent Quote Requests card ... --}}
<div class="table-responsive">
    <table class="table align-middle table-borderless dashboard-table mb-0">
        <thead class="border-bottom">
            {{-- CHANGED: Added the new class "table-header-modern" --}}
            <tr class="table-header-modern">
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Message</th>
                <th class="text-end">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentQuotes as $quote)
                <tr class="border-bottom">
                    <td class="fw-semibold text-dark">
                        <div class="d-flex align-items-center">
                            <div class="table-avatar me-2">
                                {{ strtoupper(substr($quote->name, 0, 1)) }}
                            </div>
                            {{ $quote->name }}
                        </div>
                    </td>
                    <td><a href="mailto:{{ $quote->email }}" class="text-decoration-none text-dark">{{ $quote->email }}</a></td>
                    <td class="text-muted">{{ $quote->phone }}</td>
                    <td class="text-muted"><em>{{ $quote->comment }}</em></td>
                    <td class="text-end text-muted">{{ $quote->created_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No recent quote requests found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

        </div>
    </div>
</div>





    </div>
</div>
@endsection

@push('scripts')
{{-- ApexCharts is already loaded in your main admin layout --}}
<script>
document.addEventListener("DOMContentLoaded", function() {
    // =================================================================
    // Chart 1: Website Visits (Line Chart)
    // =================================================================
    var optionsVisits = {
        series: [{
            name: "Website Visits",
            data: @json($websiteVisitsData)
        }],
        chart: {
            height: 350,
            type: 'area',
            toolbar: { show: false },
            foreColor: 'var(--brand-text)'
        },
        dataLabels: { enabled: false },
        stroke: {
            curve: 'smooth',
            width: 2,
            colors: ['var(--brand-red)']
        },
        fill: {
            type: 'gradient',
            gradient: {
                shade: 'light',
                type: "vertical",
                shadeIntensity: 0.25,
                gradientToColors: undefined,
                inverseColors: false,
                opacityFrom: 0.4,
                opacityTo: 0.1,
                stops: [0, 95, 100]
            },
            colors: ['var(--brand-red)']
        },
        xaxis: {
            type: 'datetime',
            categories: [...Array(30).keys()].map(i => {
                const d = new Date();
                d.setDate(d.getDate() - (29-i));
                return d.toISOString().slice(0,10);
            }),
            labels: {
                format: 'dd MMM',
                style: { colors: 'var(--brand-text)'}
            },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
             labels: {
                formatter: function (value) {
                    return value.toFixed(0);
                },
                style: { colors: 'var(--brand-text)'}
            },
        },
        tooltip: {
            theme: 'light',
            x: { format: 'dd MMM yyyy' }
        },
        grid: {
            borderColor: 'var(--brand-border)',
            strokeDashArray: 4
        }
    };

    var visitsChart = new ApexCharts(document.querySelector("#website-visits-chart"), optionsVisits);
    visitsChart.render();


    // =================================================================
    // Chart 2: Contract Status (Donut Chart)
    // =================================================================
    var optionsStatus = {
        series: @json($contractStatusData),
        chart: {
            type: 'donut',
            height: 350,
            foreColor: 'var(--brand-text)'
        },
        labels: ['Active', 'Expiring Soon', 'New This Month'],
        colors: ['#22c55e', '#f59e0b', 'var(--brand-red)'],
        dataLabels: {
            enabled: true,
            style: {
                fontSize: '14px',
                fontWeight: 'bold',
            },
             dropShadow: {
                enabled: false,
            }
        },
        legend: {
            position: 'bottom',
            labels: { colors: 'var(--brand-heading)' }
        },
        plotOptions: {
          pie: {
            donut: {
              labels: {
                show: true,
                name: {
                  show: true,
                  color: 'var(--brand-text)',
                },
                value: {
                  show: true,
                  fontSize: '24px',
                  fontWeight: 'bold',
                  color: 'var(--brand-heading)',
                },
                total: {
                    show: true,
                    label: 'Total Contracts',
                    color: 'var(--brand-text)',
                    formatter: function (w) {
                        return w.globals.seriesTotals.reduce((a, b) => { return a + b }, 0)
                    }
                }
              }
            }
          }
        },
        tooltip: { theme: 'light' }
    };

    var statusChart = new ApexCharts(document.querySelector("#contract-status-chart"), optionsStatus);
    statusChart.render();
});
// ... (inside the DOMContentLoaded event listener, after the other charts)

// =================================================================
// Chart 3: Scheduled Maintenance Forecast (Bar Chart)
// =================================================================
var optionsScheduled = {
    series: [{
        name: 'Services Due',
        data: @json($maintenanceScheduleChartData)
    }],
    chart: {
        type: 'bar',
        height: 250,
        toolbar: { show: false },
        foreColor: 'var(--brand-text)'
    },
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '45%',
            borderRadius: 4,
            distributed: true, // This will give each bar a different color from the palette
        },
    },
    dataLabels: { enabled: false },
    stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
    },
    xaxis: {
        categories: @json($maintenanceScheduleChartLabels),
        labels: { style: { colors: 'var(--brand-text)'} }
    },
    yaxis: {
        title: { text: 'Number of Services' },
        labels: {
            formatter: function (val) {
                return val.toFixed(0);
            }
        }
    },
    fill: { opacity: 1 },
    colors: ['#ef4444', '#f97316', '#eab308', '#22c55e'], // Red, Orange, Yellow, Green
    legend: { show: false }, // Hide legend as "distributed" is true
    grid: {
        borderColor: 'var(--brand-border)',
        strokeDashArray: 4
    },
    tooltip: {
        theme: 'light',
        y: {
            formatter: function (val) {
                return val + " services"
            }
        }
    }
};

var scheduledChart = new ApexCharts(document.querySelector("#scheduled-maintenance-chart"), optionsScheduled);
scheduledChart.render();
// Chart 3: Next Maintenance Countdown (Radial Bar)
@if($nextAppointment)
    const countdownTimer = document.getElementById('countdown-timer');
    const targetDate = new Date(countdownTimer.dataset.date).getTime();

    const countdownFunction = setInterval(function() {
        const now = new Date().getTime();
        const distance = targetDate - now;

        if (distance < 0) {
            clearInterval(countdownFunction);
            document.getElementById('countdown-days').innerHTML = "!";
            document.getElementById('countdown-hours').innerHTML = "!";
            document.getElementById('countdown-minutes').innerHTML = "!";
            document.getElementById('countdown-seconds').innerHTML = "!";
            // Optionally update a status message here
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById('countdown-days').innerHTML = days;
        document.getElementById('countdown-hours').innerHTML = hours;
        document.getElementById('countdown-minutes').innerHTML = minutes;
        document.getElementById('countdown-seconds').innerHTML = seconds;

    }, 1000);
@endif
</script>
@endpush
