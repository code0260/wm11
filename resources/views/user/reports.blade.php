@extends('layouts.app')

@section('content')
<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
        <div class="row">
            {{-- Side Navigation --}}
            <div class="col-lg-3">
                @include('layouts.partials.account-nav')
            </div>

            {{-- Main Content --}}
            <div class="col-lg-9">
                {{-- Page Header --}}
                <div class="page-header">
                    <h2 class="page-title">{{ __('main.user_reports_page_title') }}</h2>
                    <p class="mt-1 text-sm text-gray-600">{{ __('main.user_reports_page_desc') }}</p>
                </div>

                {{-- Reports Table Card --}}
                <div class="reports-card">
                    <div class="table-responsive">
                        <table class="reports-table">
                            <thead>
                                <tr>
                                    <th>{{ __('main.user_reports_title') }}</th>
                                    <th>{{ __('main.user_nav_contracts') }}</th>
                                    <th>{{ __('main.user_report_dated') }}</th>
                                    <th class="text-end">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reports as $report)
                                    <tr>
                                        <td>
                                            <div class="report-title-cell">
                                                <i class="fas fa-file-pdf report-icon"></i>
                                                <span>{{ $report->title }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $report->contract->contract_number }}</td>
                                        <td>{{ $report->report_date->format('F d, Y') }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('user.report.download', ['locale' => app()->getLocale(), 'report' => $report->id]) }}" class="action-btn" title="Download Report">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center empty-state">
                                            <i class="fa-solid fa-folder-open empty-icon"></i>
                                            <p class="mt-2 font-semibold">{{ __('main.user_no_reports_found') }}</p>
                                            <p class="text-sm text-gray-500">{{ __('main.user_no_reports_desc') }}</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination Links --}}
                <div class="mt-6">
                    {{ $reports->links() }}
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@push('styles')
<style>
    /* These styles are identical to the contracts page for consistency */
    .reports-card {
        background-color: var(--card-bg, #fff);
        border: 1px solid var(--card-border, #e5e7eb);
        border-radius: 0.75rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    .reports-table {
        width: 100%;
        border-collapse: collapse;
    }
    .reports-table th, .reports-table td {
        padding: 1rem 1.5rem;
        text-align: left;
        border-bottom: 1px solid var(--card-border, #e5e7eb);
        vertical-align: middle;
    }
    .reports-table thead th {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--subtle-text, #6b7280);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background-color: var(--hover-bg, #f9fafb);
    }
    .reports-table tbody tr:last-child td {
        border-bottom: none;
    }
    .reports-table tbody tr:hover {
        background-color: var(--hover-bg, #f9fafb);
    }
    .report-title-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 600;
        color: var(--label-color, #374151);
    }
    .report-icon {
        color: #ef4444; /* Red for PDF icon */
        font-size: 1.5rem;
    }
    .action-btn {
        color: var(--subtle-text, #6b7280);
        font-size: 1.1rem;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .action-btn:hover {
        color: var(--brand-red, #A52A2A);
    }
    .empty-state {
        padding: 3rem 1rem;
    }
    .empty-icon {
        font-size: 3rem;
        color: #d1d5db;
    }
    /* Dark Mode Adjustments */
    [data-theme="dark"] .reports-card {
        background-color: var(--dm-surface);
        border-color: var(--dm-border);
    }
    [data-theme="dark"] .reports-table th, [data-theme="dark"] .reports-table td {
        border-color: var(--dm-border);
    }
    [data-theme="dark"] .reports-table thead th {
        background-color: var(--dm-bg);
        color: var(--dm-text-secondary);
    }
    [data-theme="dark"] .reports-table tbody tr:hover {
        background-color: var(--dm-bg);
    }
    [data-theme="dark"] .report-title-cell,
    [data-theme="dark"] .empty-state .font-semibold {
        color: var(--dm-text-primary);
    }
    [data-theme="dark"] .action-btn {
        color: var(--dm-text-secondary);
    }
     [data-theme="dark"] .action-btn:hover {
        color: var(--wm-red);
    }
    [data-theme="dark"] .empty-icon {
        color: #4b5563;
    }
</style>
@endpush