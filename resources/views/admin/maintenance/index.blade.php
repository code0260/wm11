@extends('layouts.admin')

@section('title', 'Manage Maintenance Appointments')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    :root {
        --brand-red: #A52A2A;
        --card-bg: #ffffff;
        --card-border: #e5e7eb;
        --label-color: #374151;
        --subtle-text: #6b7280;
        --hover-bg: #fdfdfe; /* Even more subtle hover */
        /* Status Badge Colors */
        --status-completed-bg: #dcfce7;      
        --status-completed-text: #166534;
        --status-confirmed-bg: #dbeafe;      
        --status-confirmed-text: #1e40af;
        --status-pending-confirm-bg: #fef3c7; 
        --status-pending-confirm-text: #92400e;
        --status-pending-review-bg: #fffbeb; 
        --status-pending-review-text: #b45309; 
        --status-canceled-bg: #fee2e2;        
        --status-canceled-text: #991b1b;
        --status-scheduled-bg: #e5e7eb;      
        --status-scheduled-text: #374151;
        /* Priority Colors */
        --priority-high: #ef4444; /* Red */
        --priority-medium: #f59e0b; /* Amber */
        --priority-low: #9ca3af; /* Gray */
    }

    .page-header { 
        border-bottom: 1px solid var(--card-border); 
        padding-bottom: 2.5rem; 
        margin-bottom: 2.5rem; 
    }

    .primary-action-btn { 
        background-color: var(--brand-red); 
        color: #fff; 
        border-color: var(--brand-red); 
        font-weight: 700; 
        font-size: 1.25rem; 
        padding: 0.8rem 1.8rem; 
        border-radius: 8px; 
    }

    .primary-action-btn:hover { 
        background-color: #842222; 
        color: #fff; 
    }
    
    .maintenance-list-container {
        background-color: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 0.75rem;
        box-shadow: 0 2px 6px rgba(0,0,0,0.07);
    }

    .appointment-item {
        display: grid;
        grid-template-columns: auto 1fr auto; /* Priority | Details | Actions */
        align-items: center;
        padding: 2rem; /* Increased padding */
        gap: 2.5rem; /* Increased gap */
        border-bottom: 1px solid var(--card-border);
        transition: background-color 0.25s ease;
        font-size: 1.2rem; /* Bigger overall font */
    }

    .appointment-item:last-child { 
        border-bottom: none; 
    }

    .appointment-item:hover { 
        background-color: var(--hover-bg); 
    }
    
    .priority-bar {
        width: 8px;
        height: 100%;
        border-radius: 4px;
    }

    .priority-high { background-color: var(--priority-high); }
    .priority-medium { background-color: var(--priority-medium); }
    .priority-low { background-color: var(--priority-low); }

    .appointment-content {
        display: grid;
        grid-template-columns: 1.5fr 2.5fr 1.3fr 1.3fr; /* Date | Customer | Technician | Status */
        align-items: center;
        gap: 2rem;
        width: 100%;
    }

    .appointment-date .date {
        font-size: 1.5rem; /* Larger font */
        font-weight: 700;
        color: var(--label-color);
    }

    .appointment-date .time {
        font-size: 1.2rem; /* Larger font */
        color: var(--subtle-text);
    }

    .appointment-details .customer-name {
        font-size: 1.3rem; /* Larger font */
        font-weight: 700;
    }

    .appointment-details .contract-info {
        font-size: 1.1rem; /* Larger font */
        color: var(--subtle-text);
    }

    .technician-name { 
        font-weight: 600; 
        font-size: 1.1rem;
    }

    .status-badge { 
        display: inline-block; 
        padding: 0.4em 1em; 
        font-size: 1rem; 
        font-weight: 700; 
        border-radius: 50rem; 
    }

    .status-completed { background-color: var(--status-completed-bg); color: var(--status-completed-text); }
    .status-confirmed-by-customer { background-color: var(--status-confirmed-bg); color: var(--status-confirmed-text); }
    .status-pending-customer-confirmation { background-color: var(--status-pending-confirm-bg); color: var(--status-pending-confirm-text); }
    .status-pending-admin-review { background-color: var(--status-pending-review-bg); color: var(--status-pending-review-text); }
    .status-canceled { background-color: var(--status-canceled-bg); color: var(--status-canceled-text); }
    .status-scheduled { background-color: var(--status-scheduled-bg); color: var(--status-scheduled-text); }

    .appointment-actions { 
        flex-shrink: 0; 
    }

    .actions-list {
        display: flex; 
        justify-content: flex-end; 
        gap: 1.5rem; 
    }

    .actions-list a, .actions-list button { 
        color: var(--subtle-text); 
        text-decoration: none; 
        font-size: 1.6rem; /* Bigger icons */
        transition: color 0.2s; 
        background: none; 
        border: none; 
        padding: 0; 
        cursor: pointer; 
    }

    .actions-list a:hover, .actions-list button:hover { 
        color: var(--brand-red); 
    }

    /* =================================================================
   NEW: MOBILE RESPONSIVE ADJUSTMENTS
================================================================= */
@media (max-width: 991px) {
    .appointment-item {
        /* On tablet, change to a 2-column layout: (Priority + Main Info) | Actions */
        grid-template-columns: auto 1fr; 
        gap: 1.5rem;
        padding: 1.5rem;
    }
    .appointment-actions {
        grid-column: 2; /* Move actions to the second column */
        justify-self: end; /* Align actions to the end */
        padding-top: 1rem;
        border-top: 1px solid var(--card-border);
        width: 100%;
    }
    .appointment-content {
        /* On tablet, stack some items to save horizontal space */
        grid-template-columns: 1fr 1fr;
        gap: 1rem 1.5rem;
    }
    .appointment-content .technician-name,
    .appointment-content .appointment-status {
        grid-column: span 2; /* Make technician and status take full width */
    }
}

@media (max-width: 767px) {
    .appointment-item {
        /* On mobile, stack everything vertically */
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
    }
    .priority-bar {
        width: 100%; /* Make priority bar a top border */
        height: 6px;
    }
    .appointment-content {
        /* Stack all info vertically */
        grid-template-columns: 1fr;
        width: 100%;
        gap: 1rem;
    }
    .appointment-date .date,
    .appointment-details .customer-name {
        font-size: 1.1rem; /* Adjust font sizes for mobile */
    }
    .appointment-date .time,
    .appointment-details .contract-info,
    .technician-name {
        font-size: 0.9rem;
    }
    .status-badge {
        font-size: 0.8rem;
    }
    .appointment-actions {
        padding-top: 1rem;
        border-top: 1px solid var(--card-border);
        width: 100%;
    }
    .actions-list {
        font-size: 1.3rem;
        gap: 2rem;
        justify-content: flex-start; /* Align icons to the left */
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
                <h3>Manage Maintenance</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10 mb-0">
                    <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li><div class="text-tiny">Maintenance</div></li>
                </ul>
            </div>
            <a class="btn primary-action-btn" href="{{ route('admin.contracts.index', ['locale' => app()->getLocale()]) }}">
                <i class="icon-plus me-1"></i> Schedule New Maintenance
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        {{-- New Maintenance List Card --}}
        <div class="maintenance-list-container">
            @forelse ($appointments as $appointment)
                @php
                    $appointmentDate = \Carbon\Carbon::parse($appointment->appointment_date);
                    $priority = 'low'; // Default
                    if ($appointment->status !== 'Completed' && $appointment->status !== 'Canceled') {
                        if ($appointmentDate->isToday() || $appointmentDate->isPast()) {
                            $priority = 'high';
                        } elseif ($appointmentDate->isBetween(now(), now()->addDays(7))) {
                            $priority = 'medium';
                        }
                    }
                @endphp
                <div class="appointment-item">
                    <div class="priority-bar priority-{{ $priority }}"></div>
                    <div class="appointment-content">
                        <div class="appointment-date">
                            <div class="date">{{ $appointmentDate->format('M d, Y') }}</div>
                            <div class="time">{{ $appointmentDate->format('h:i A') }}</div>
                        </div>
                        <div class="appointment-details">
                            <div class="customer-name">{{ $appointment->contract->user->name }}</div>
                            <div class="contract-info">
                                {{ $appointment->contract->product->name }} ({{ $appointment->contract->contract_number }})
                            </div>
                        </div>
                        <div class="technician-name">
                           <i class="fas fa-user-cog me-2 text-muted"></i>{{ $appointment->technician_name ?? 'Not Assigned' }}
                        </div>
                        <div class="appointment-status">
                            @php $status_class = str_replace(' ', '-', strtolower($appointment->status)); @endphp
                            <span class="status-badge status-{{ $status_class }}">{{ $appointment->status }}</span>
                        </div>
                    </div>
                    <div class="appointment-actions">
                         <div class="actions-list">
                            <a href="{{ route('admin.users.show', ['locale' => app()->getLocale(), 'user' => $appointment->contract->user_id]) }}" title="View Customer"><i class="fas fa-user"></i></a>
                            <a href="{{ route('admin.maintenance-appointments.edit', ['locale' => app()->getLocale(), 'maintenance_appointment' => $appointment->id]) }}" title="Edit Appointment"><i class="fas fa-pencil-alt"></i></a>
                            <button type="button" class="text-danger delete-btn" title="Delete Appointment" data-form-id="delete-form-{{ $appointment->id }}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            <form id="delete-form-{{ $appointment->id }}" action="{{ route('admin.maintenance-appointments.destroy', ['locale' => app()->getLocale(), 'maintenance_appointment' => $appointment->id]) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <h4>No Maintenance Appointments</h4>
                    <p>Schedule a new appointment from the contracts page.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $appointments->links() }}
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
                    text: "This will permanently delete this appointment record.",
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
