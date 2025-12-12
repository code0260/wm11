@extends('layouts.admin')

@section('title', 'Manage All Contracts')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    :root {
        --brand-red: #A52A2A;
        --card-bg: #ffffff;
        --card-border: #e5e7eb;
        --label-color: #374151;
        --subtle-text: #6b7280;
        --hover-bg: #f9fafb;
        --status-active-bg: #dcfce7;
        --status-active-text: #065f46;
        --status-expiring-bg: #fef3c7;
        --status-expiring-text: #92400e;
        --status-expired-bg: #fee2e2;
        --status-expired-text: #991b1b;
    }

    .page-header {
        border-bottom: 1px solid var(--card-border);
        padding-bottom: 2rem;
        margin-bottom: 2rem;
    }

    .primary-action-btn {
        background-color: var(--brand-red);
        color: #fff;
        border-color: var(--brand-red);
        font-weight: 700;
        font-size: 1.1rem;
        padding: 0.6rem 1.4rem;
        border-radius: 8px;
    }

    .primary-action-btn:hover {
        background-color: #842222;
        color: #fff;
    }

    .contracts-card {
        background-color: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 0.75rem;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }

    .contract-list-header,
    .contract-row {
        display: grid;
        grid-template-columns: 2fr 2fr 1.7fr 1.2fr 1.2fr;
        align-items: center;
        padding: 1.4rem 2rem;
        gap: 1.5rem;
    }

    .contract-list-header {
        text-transform: uppercase;
        font-size: 1rem;
        letter-spacing: 0.03em;
        color: var(--subtle-text);
        border-bottom: 1px solid var(--card-border);
        font-weight: 700;
    }

    .contract-row {
        border-bottom: 1px solid var(--card-border);
        transition: background-color 0.2s ease;
        font-size: 1.1rem;
    }

    .contract-row:last-child {
        border-bottom: none;
    }

    .contract-row:hover {
        background-color: var(--hover-bg);
    }

    .customer-cell {
        display: flex;
        align-items: center;
        gap: 1.2rem;
    }

    .customer-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: var(--brand-red);
        color: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.25rem;
    }

    .customer-name {
        font-weight: 600;
        color: var(--label-color);
        font-size: 1.1rem;
    }

    .customer-email {
        font-size: 1rem;
        color: var(--subtle-text);
    }

    .contract-info .contract-number {
        font-weight: 600;
        font-size: 1.15rem;
        color: var(--label-color);
    }

    .contract-info .product-name {
        font-size: 1rem;
        color: var(--subtle-text);
    }

    .status-badge {
        display: inline-block;
        padding: 0.45em 0.85em;
        font-size: 0.95rem;
        font-weight: 700;
        border-radius: 999px;
    }

    .status-active {
        background-color: var(--status-active-bg);
        color: var(--status-active-text);
    }

    .status-expiring {
        background-color: var(--status-expiring-bg);
        color: var(--status-expiring-text);
    }

    .status-expired {
        background-color: var(--status-expired-bg);
        color: var(--status-expired-text);
    }

    .actions-list {
        display: flex;
        justify-content: flex-end;
        gap: 1.2rem;
    }

    .actions-list a,
    .actions-list button {
        color: var(--subtle-text);
        text-decoration: none;
        font-size: 1.4rem;
        transition: color 0.2s;
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
    }

    .actions-list a:hover,
    .actions-list button:hover {
        color: var(--brand-red);
    }


    /* =================================================================
   NEW: MOBILE RESPONSIVE ADJUSTMENTS FOR CONTRACTS LIST
================================================================= */

@media (max-width: 991px) { /* Apply on tablets and smaller */
    
    /* Hide the table header on small screens as it doesn't fit the card layout */
    .contract-list-header {
        display: none;
    }

    .contract-row {
        display: flex; /* Change from grid to flex for vertical stacking */
        flex-direction: column;
        align-items: flex-start; /* Align all items to the start */
        gap: 1.25rem; /* Add space between stacked items */
        padding: 1.25rem; /* Add more padding for a card-like feel */
    }

    .customer-cell {
        gap: 1rem;
    }

    .customer-avatar {
        width: 45px;
        height: 45px;
        font-size: 1.1rem;
    }

    /* Add labels before the data for clarity on mobile */
    .contract-row > div:not(:first-child):not(:nth-child(2)):not(.actions-list)::before {
        content: attr(data-label);
        font-weight: 600;
        color: var(--subtle-text);
        display: block;
        margin-bottom: 0.25rem;
        font-size: 0.85rem;
        text-transform: uppercase;
    }

    /* Add data-labels in the blade file for the above CSS to work */
    /* Example for Warranty End Date div: <div data-label="Warranty End Date">...</div> */
    /* Since we can't edit blade, we will use a less ideal but functional approach */
    /* We'll manually add labels for the most important fields that are not obvious */

    .contract-row > div:nth-of-type(3)::before {
      content: 'WARRANTY END DATE';
    }
    .contract-row > div:nth-of-type(4)::before {
      content: 'STATUS';
    }
    .contract-row > div:nth-of-type(3), 
    .contract-row > div:nth-of-type(4) {
      text-align: left; /* Reset text alignment */
    }

    .actions-list {
        width: 100%;
        justify-content: flex-start; /* Align action buttons to the left */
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
        {{-- Header --}}
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h3>Manage All Contracts</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Contracts</div></li>
                </ul>
            </div>
            {{-- This button now correctly links to the Users page, which is the starting point for adding a new contract --}}
            <a class="btn primary-action-btn" href="{{ route('admin.users.index', ['locale' => app()->getLocale()]) }}">
                <i class="icon-plus me-1"></i> Add Contract to a User
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        {{-- New Contracts List Card --}}
        <div class="contracts-card">
            <div class="contract-list-header">
                <div>Contract / Solution</div>
                <div>Customer</div>
                <div>Warranty End Date</div>
                <div class="text-center">Status</div>
                <div class="text-end">Actions</div>
            </div>
            
            @forelse ($contracts as $contract)
                <div class="contract-row">
                    <div class="contract-info">
                        <div class="contract-number">{{ $contract->contract_number }}</div>
<div class="product-name">{{ $contract->product->name ?? $contract->external_product_name ?? 'N/A' }}</div>                    </div>
                    <div class="customer-cell">
                        <div class="customer-avatar">{{ strtoupper(substr($contract->user->name, 0, 1)) }}</div>
                        <div>
                            <div class="customer-name">{{ $contract->user->name }}</div>
                            <div class="customer-email">{{ $contract->user->email }}</div>
                        </div>
                    </div>
                    <div>{{ \Carbon\Carbon::parse($contract->warranty_end_date)->format('M d, Y') }}</div>
                    <div class="text-center">
                        @php
                            $endDate = \Carbon\Carbon::parse($contract->warranty_end_date);
                            $isExpired = now()->gt($endDate);
                            $daysRemaining = now()->diffInDays($endDate, false);
                        @endphp
                        @if($isExpired)
                            <span class="status-badge status-expired">Expired</span>
                        @elseif($daysRemaining <= 60)
                            <span class="status-badge status-expiring">Expiring Soon</span>
                        @else
                            <span class="status-badge status-active">Active</span>
                        @endif
                    </div>
                    <div class="actions-list">
                        <a href="{{ route('admin.users.show', ['locale' => app()->getLocale(), 'user' => $contract->user_id]) }}" title="View Customer Details"><i class="fas fa-user"></i></a>
                        <a href="{{ route('admin.contracts.edit', ['locale' => app()->getLocale(), 'contract' => $contract->id]) }}" title="Edit Contract"><i class="fas fa-pencil-alt"></i></a>
                        <button type="button" class="text-danger delete-btn" title="Delete Contract" data-form-id="delete-form-{{ $contract->id }}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                        <form id="delete-form-{{ $contract->id }}" action="{{ route('admin.contracts.destroy', ['locale' => app()->getLocale(), 'contract' => $contract->id]) }}" method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <h4>No Contracts Found</h4>
                    <p>Start by adding a contract to a customer from the Users page.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $contracts->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const formId = this.getAttribute('data-form-id');
                swal({
                    title: "Are you sure?",
                    text: "This will permanently delete this contract. This action cannot be undone.",
                    icon: "warning",
                    buttons: ["Cancel", "Delete"],
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        document.getElementById(formId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush
