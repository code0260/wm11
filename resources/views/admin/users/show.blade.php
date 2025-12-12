@extends('layouts.admin')

@section('title', 'Customer Details: ' . $user->name)

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    /* Root colors and variables */
    :root {
        --brand-red: #A52A2A;
        --brand-red-dark: #7a1f1f;
        --card-bg: #ffffff;
        --card-border: #e2e8f0;
        --label-color: #1f2937; /* Dark slate */
        --subtle-text: #6b7280; /* Gray */
        --hover-bg: #f9fafb;
        --shadow-light: rgba(0,0,0,0.07);
        --font-base: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Body and container */
    body, .main-content-inner, .main-content-wrap {
        font-family: var(--font-base);
        background-color: #f3f4f6; /* Light gray background */
        color: var(--label-color);
    }

    /* Page Header */
    .page-header {
        border-bottom: 1px solid var(--card-border);
        padding: 2rem 1.5rem;
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
        border-radius: 0.8rem;
        box-shadow: 0 6px 15px var(--shadow-light);
    }
    .customer-header {
        display: flex;
        align-items: center;
        gap: 2rem;
    }
    .customer-avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background-color: var(--brand-red);
        color: white;
        font-weight: 700;
        font-size: 2.6rem;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 0 10px var(--brand-red-dark);
        user-select: none;
        text-transform: uppercase;
    }
    .customer-name {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 0.15rem;
        letter-spacing: 0.02em;
    }
    .customer-email {
        font-size: 1.1rem;
        color: var(--subtle-text);
        user-select: text;
    }
    /* New style for expiration date */
    .customer-expiration {
        font-size: 1.1rem;
        color: var(--subtle-text);
        user-select: text;
        margin-top: 0.25rem; /* Add some spacing */
    }
    .customer-expiration.expired {
        color: #dc3545; /* Red color for expired accounts */
        font-weight: 600;
    }


    /* Header buttons */
    .page-header > div:last-child a {
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 8px;
        padding: 0.7rem 1.8rem;
        margin-left: 0.8rem;
        transition: background-color 0.3s ease;
    }
    .btn.btn-secondary {
        background-color: #f3f4f6;
        color: var(--label-color);
        border: 1px solid #d1d5db;
    }
    .btn.btn-secondary:hover {
        background-color: #e5e7eb;
    }
    .primary-action-btn {
        background-color: var(--brand-red);
        color: #fff;
        border: 1px solid var(--brand-red);
    }
    .primary-action-btn:hover {
        background-color: var(--brand-red-dark);
        border-color: var(--brand-red-dark);
    }
    .primary-action-btn i {
        vertical-align: middle;
    }

    /* Card style */
    .details-card {
        background: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 12px;
        box-shadow: 0 6px 18px var(--shadow-light);
        margin-bottom: 2.5rem;
        overflow: hidden;
        transition: box-shadow 0.3s ease;
    }
    .details-card:hover {
        box-shadow: 0 12px 28px var(--shadow-light);
    }

    /* Card Header */
    .card-header-custom {
        padding: 1.8rem 2.4rem;
        border-bottom: 1px solid var(--card-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fafafa;
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--brand-red);
        letter-spacing: 0.05em;
    }
    .card-header-custom a.btn-sm {
        font-size: 1.1rem;
        font-weight: 600;
        padding: 0.5rem 1.3rem;
        border-radius: 6px;
        border: 1.5px solid var(--brand-red);
        background: transparent;
        color: var(--brand-red);
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .card-header-custom a.btn-sm:hover {
        background-color: var(--brand-red);
        color: #fff;
        box-shadow: 0 0 12px var(--brand-red);
    }

    /* Card Body */
    .card-body-custom {
        padding: 2rem 2.4rem;
        font-size: 1.15rem;
        color: var(--label-color);
    }

    /* Contract Grid */
    .contract-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 2rem 3rem;
        margin-bottom: 2rem;
    }
    .detail-item p {
        margin: 0 0 0.4rem 0;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--subtle-text);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .detail-item h6 {
        font-weight: 700;
        font-size: 1.2rem;
        color: var(--label-color);
        user-select: text;
    }

    /* Separator line */
    hr.my-4 {
        border-color: var(--card-border);
        border-width: 1px 0 0 0;
        margin: 2.5rem 0;
    }

    /* Maintenance schedule header */
    .d-flex.justify-content-between.align-items-center.mb-3 h6 {
        font-weight: 700;
        font-size: 1.3rem;
        color: var(--brand-red);
        margin: 0;
    }
    .btn-outline-secondary {
        font-weight: 600;
        font-size: 1rem;
        padding: 0.4rem 1rem;
        border-radius: 6px;
        transition: all 0.3s ease;
        color: var(--brand-red);
        border-color: var(--brand-red);
        background: transparent;
    }
    .btn-outline-secondary:hover {
        background-color: var(--brand-red);
        color: #fff;
        box-shadow: 0 0 12px var(--brand-red);
        border-color: var(--brand-red);
    }

    /* Maintenance List */
    .maintenance-list {
        list-style: none;
        margin: 0;
        padding: 0;
        border-radius: 0.6rem;
        box-shadow: inset 0 0 0 1px var(--card-border);
        overflow: hidden;
        font-size: 1.15rem;
    }
    .maintenance-list .list-group-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.2rem 1.8rem;
        border-bottom: 1px solid var(--card-border);
        background-color: #fff;
        transition: background-color 0.3s ease;
        cursor: default;
        user-select: text;
    }
    .maintenance-list .list-group-item:hover {
        background-color: var(--hover-bg);
    }
    .maintenance-list .list-group-item:first-child {
        border-top-left-radius: 0.6rem;
        border-top-right-radius: 0.6rem;
    }
    .maintenance-list .list-group-item:last-child {
        border-bottom-left-radius: 0.6rem;
        border-bottom-right-radius: 0.6rem;
        border-bottom: none;
    }

    /* Status badges */
    .badge-status {
        padding: 0.35em 1em;
        border-radius: 50rem;
        font-weight: 700;
        font-size: 1rem;
        white-space: nowrap;
        user-select: none;
        transition: background-color 0.3s ease, color 0.3s ease;
    }
    .status-completed {
        background-color: #dcfce7;
        color: #166534;
        box-shadow: 0 0 6px #16653450;
    }
    .status-confirmed-by-customer, .status-pending-admin-review {
        background-color: #dbeafe;
        color: #1e40af;
        box-shadow: 0 0 6px #1e40af50;
    }
    .status-pending-customer-confirmation {
        background-color: #fef3c7;
        color: #92400e;
        box-shadow: 0 0 6px #92400e50;
    }
    .status-canceled {
        background-color: #fee2e2;
        color: #991b1b;
        box-shadow: 0 0 6px #991b1b50;
    }
    .status-scheduled {
        background-color: #e5e7eb;
        color: #374151;
        box-shadow: 0 0 6px #37415150;
    }

    /* Actions list inside maintenance items */
    .actions-list a {
        color: var(--subtle-text);
        font-size: 1.4rem;
        padding: 0.15rem 0.35rem;
        transition: color 0.25s ease;
        user-select: none;
        display: inline-flex;
        align-items: center;
    }
    .actions-list a:hover {
        color: var(--brand-red);
    }


    /* =================================================================
   NEW: MOBILE RESPONSIVE ADJUSTMENTS
================================================================= */
@media (max-width: 767px) {
    /* --- Main Page Header --- */
    .page-header {
        flex-direction: column; /* Stack header items vertically */
        align-items: flex-start !important; /* Align to the start */
        gap: 1.5rem; /* Add space between items */
    }
    .customer-header {
        flex-direction: column; /* Stack avatar and name vertically */
        align-items: flex-start !important;
        gap: 1rem;
    }
    .customer-avatar {
        width: 60px; /* Make avatar smaller */
        height: 60px;
        font-size: 2rem;
    }
    .customer-name {
        font-size: 1.8rem; /* Adjust font sizes */
    }
    .customer-email, .customer-expiration {
        font-size: 1rem;
    }
    .page-header > div:last-child {
        display: flex;
        width: 100%;
        gap: 0.5rem;
    }
    .page-header > div:last-child a {
        flex-grow: 1; /* Make buttons take equal space */
        text-align: center;
    }

    /* --- Card Headers --- */
    .card-header-custom {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem;
    }
    .card-header-custom a.btn-sm {
        width: 100%;
        justify-content: center;
    }

    /* --- Card Body --- */
    .card-body-custom {
        padding: 1.25rem;
    }

    /* --- Maintenance List Items --- */
    .maintenance-list .list-group-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
    }
    .maintenance-list .list-group-item .d-flex {
        width: 100%;
        justify-content: space-between;
    }
    .badge-status {
        font-size: 0.9rem;
    }
}
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        {{-- Header --}}
        <div class="page-header">
            <div class="customer-header">
                <div class="customer-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div>
                    <h1 class="customer-name mb-0">{{ $user->name }}</h1>
                    <p class="customer-email mb-0">{{ $user->email }}</p>
                    {{-- NEW: Account Expiration Date --}}
               @if ($user->account_expires_at)
    {{-- تأكد من تحويله إلى Carbon هنا لضمان استخدام الدوال بشكل صحيح --}}
    @php
        $accountExpirationDate = $user->account_expires_at;
        // إذا لم يكن account_expires_at كائن Carbon بالفعل (مثلاً لو كان نص قادم من old() أو مشكلة في الكاستنج)
        // فهذا التحقق يضمن تحويله.
        if (!($accountExpirationDate instanceof \Carbon\Carbon)) {
            try {
                $accountExpirationDate = \Carbon\Carbon::parse($accountExpirationDate);
            } catch (\Exception $e) {
                $accountExpirationDate = null; // إذا فشل التحويل، نعتبره غير موجود
            }
        }
    @endphp

    @if ($accountExpirationDate)
        <p class="customer-expiration {{ $accountExpirationDate->lessThan(now()) ? 'expired' : '' }} mb-0">
            Account Expires: {{ $accountExpirationDate->format('M d, Y') }}
            @if ($accountExpirationDate->lessThan(now()))
                (Expired)
            @endif
        </p>
    @else
        <p class="customer-expiration mb-0">Account Expiration: Not Set (Invalid Date)</p>
    @endif
@else
    <p class="customer-expiration mb-0">Account Expiration: Not Set</p>
@endif
                </div>
            </div>
            <div>
                <a class="btn btn-secondary me-2" href="{{ route('admin.users.index', ['locale' => app()->getLocale()]) }}">Back to Users</a>
                <a class="btn primary-action-btn" href="{{ route('admin.users.edit', ['locale' => app()->getLocale(), 'user' => $user->id]) }}">
                    <i class="fas fa-pencil-alt me-1"></i> Edit User
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        {{-- Contracts Section --}}
        <div class="details-card">
            <div class="card-header-custom">
                <h2>Customer Contracts</h2>
                <a class="btn btn-sm primary-action-btn" href="{{ route('admin.contracts.create', ['locale' => app()->getLocale(), 'user' => $user->id]) }}">
                    <i class="icon-plus me-1"></i> Add New Contract
                </a>
            </div>
            <div class="card-body-custom">
                @forelse($contracts as $contract)
                    <div class="details-card mb-5">
                        <div class="card-header-custom">
                            <h3><i class="fas fa-file-signature me-2 text-muted"></i>Contract #{{ $contract->contract_number }}</h3>
                        </div>
                        <div class="card-body-custom">
                            <div class="contract-details-grid">
                                <div class="detail-item">
                                    <p>Solution / Product</p>
                                    <h6>{{ $contract->product->name ?? $contract->external_product_name ?? 'N/A' }}</h6>
                                </div>
                                <div class="detail-item">
                                    <p>Elevator Serial #</p>
                                    <h6>{{ $contract->elevator_serial_number }}</h6>
                                </div>
                                <div class="detail-item">
                                    <p>Warranty Type</p>
                                    <h6>{{ $contract->warranty_type }}</h6>
                                </div>
                                <div class="detail-item">
                                    <p>Warranty End Date</p>
                                    <h6>{{ \Carbon\Carbon::parse($contract->warranty_end_date)->format('M d, Y') }}</h6>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h3 class="mb-0">Maintenance Schedule</h3>
                                <a href="{{ route('admin.contracts.maintenance-appointments.create', $contract->id) }}" class="btn btn-outline-secondary">Schedule New</a>
                            </div>

                            @if($contract->maintenanceAppointments->isNotEmpty())
                                <ul class="maintenance-list">
                                    @foreach($contract->maintenanceAppointments->sortBy('appointment_date') as $appointment)
                                        <li class="list-group-item">
                                            <div>
                                                <strong>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y, h:i A') }}</strong>
                                                <small class="text-muted ms-3">({{ $appointment->technician_name ?? 'N/A' }})</small>
                                            </div>
                                            <div class="d-flex align-items-center gap-4">
                                                @php $status_class = str_replace(' ', '-', strtolower($appointment->status)); @endphp
                                                <span class="badge-status status-{{ $status_class }}">{{ $appointment->status }}</span>
                                                <div class="actions-list">
                                                    <a href="{{ route('admin.maintenance-appointments.edit', $appointment->id) }}" title="Edit"><i class="fas fa-pencil-alt"></i></a>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-center text-muted p-5 mb-0" style="font-size: 1.2rem;">No maintenance appointments scheduled for this contract.</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center p-5" style="font-size: 1.3rem; color: var(--subtle-text);">
                        <p>This customer does not have any contracts yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.delete-btn').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const formId = btn.dataset.formId;
                swal({
                    title: "Delete this user?",
                    text: "This will remove the user and all their data.",
                    icon: "warning",
                    buttons: ["Cancel", "Yes, Delete"],
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        document.getElementById(formId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush