@extends('layouts.admin')

@section('title', 'All Maintenance Reports')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    /* These styles are identical to the contracts page for consistency */
    :root {
        --brand-red: #A52A2A;
        --card-bg: #ffffff;
        --card-border: #e5e7eb;
        --label-color: #374151;
        --subtle-text: #6b7280;
        --hover-bg: #f9fafb;
    }
    .page-header {
        border-bottom: 1px solid var(--card-border);
        padding-bottom: 1.5rem;
        margin-bottom: 2rem;
    }
    .primary-action-btn {
        background-color: var(--brand-red);
        color: #fff;
        border: none;
        font-weight: 600;
        font-size: 1rem;
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        transition: background-color 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .primary-action-btn:hover {
        background-color: #842222;
        color: #fff;
    }
    .list-card {
        background-color: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 0.75rem;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    .list-header,
    .list-row {
        display: grid;
        grid-template-columns: 3fr 3fr 2fr 2fr 1.5fr; /* Grid for desktop */
        align-items: center;
        padding: 1rem 1.5rem;
        gap: 1rem;
    }
    .list-header {
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.03em;
        color: var(--subtle-text);
        border-bottom: 2px solid var(--card-border);
        font-weight: 600;
    }
    .list-row {
        border-bottom: 1px solid var(--card-border);
        transition: background-color 0.2s ease;
        font-size: 1rem;
    }
    .list-row:last-child { border-bottom: none; }
    .list-row:hover { background-color: var(--hover-bg); }
    .customer-cell { display: flex; align-items: center; gap: 1rem; }
    .customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e2e8f0;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1rem;
    }
    .customer-name { font-weight: 600; color: var(--label-color); }
    .customer-email { font-size: 0.85rem; color: var(--subtle-text); }
    .item-info .item-title { font-weight: 600; color: var(--label-color); }
    .item-info .item-subtitle { font-size: 0.85rem; color: var(--subtle-text); }
    .actions-list {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
    }
    .actions-list a, .actions-list button {
        color: var(--subtle-text);
        text-decoration: none;
        font-size: 1.1rem;
        transition: color 0.2s;
        background: none; border: none; padding: 0.5rem; cursor: pointer;
    }
    .actions-list a:hover, .actions-list button:hover { color: var(--brand-red); }

    @media (max-width: 991px) {
        .list-header { display: none; }
        .list-row {
            grid-template-columns: 1fr; /* Single column on mobile */
            gap: 1rem;
            padding: 1rem;
        }
        .list-row > div:not(.customer-cell):not(.item-info):not(.actions-list)::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--subtle-text);
            display: block;
            margin-bottom: 0.25rem;
            font-size: 0.75rem;
            text-transform: uppercase;
        }
        .actions-list {
            width: 100%;
            justify-content: flex-start;
            border-top: 1px solid var(--card-border);
            padding-top: 1rem;
            margin-top: 0.5rem;
        }
    }
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        {{-- Page Header --}}
        <div class="page-header flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>All Maintenance Reports</h3>
            <a href="{{ route('admin.reports.create', ['locale' => app()->getLocale()]) }}" class="primary-action-btn">
                <i class="fas fa-plus"></i> Create New Report
            </a>
        </div>

        {{-- Reports List Card --}}
        <div class="list-card">
            <div class="list-header">
                <div>Report Title</div>
                <div>Customer</div>
                <div>Contract No.</div>
                <div>Report Date</div>
                <div class="text-end">Actions</div>
            </div>

            @forelse ($reports as $report)
                <div class="list-row">
                    <div class="item-info">
                        <div class="item-title">{{ $report->title }}</div>
                    </div>

                    <div class="customer-cell">
                        <div class="customer-avatar">{{ strtoupper(substr($report->user->name, 0, 1)) }}</div>
                        <div>
                            <div class="customer-name">{{ $report->user->name }}</div>
                            <div class="customer-email">{{ $report->user->email }}</div>
                        </div>
                    </div>

                    <div data-label="Contract No.">{{ $report->contract->contract_number }}</div>

                    <div data-label="Report Date">{{ $report->report_date->format('M d, Y') }}</div>

                    <div class="actions-list">
                        <a href="{{ route('admin.reports.show', ['locale' => app()->getLocale(), 'report' => $report->id]) }}" target="_blank" title="Download Report"><i class="fas fa-download"></i></a>
                        <a href="{{ route('admin.reports.edit', ['locale' => app()->getLocale(), 'report' => $report->id]) }}" title="Edit Report"><i class="fas fa-pencil-alt"></i></a>
                        <form action="{{ route('admin.reports.destroy', ['locale' => app()->getLocale(), 'report' => $report->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this report?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Delete Report"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center p-5 text-muted">
                    No reports have been created yet.
                </div>
            @endforelse
        </div>
        
        {{-- Pagination Links --}}
        <div class="mt-5">
            {{ $reports->links() }}
        </div>
    </div>
</div>
@endsection