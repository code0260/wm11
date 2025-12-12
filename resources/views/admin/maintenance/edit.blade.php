@extends('layouts.admin')

@section('title', 'Edit Maintenance Appointment')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    :root {
        --brand-red: #A52A2A;
        --card-bg: #ffffff;
        --card-border: #e5e7eb;
        --input-bg: #f9fafb;
        --label-color: #374151;
        --subtle-text: #6b7280;
    }
    .form-card {
        background-color: var(--card-bg);
        border: 1px solid var(--card-border);
        border-radius: 0.75rem;
        padding: 2rem;
        box-shadow: 0 1px 3px 0 rgba(0,0,0,0.05);
        max-width: 800px;
        margin: 0 auto;
    }
    .form-card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--brand-red);
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--card-border);
    }
    .form-card-title i { margin-right: 0.75rem; }
    .form-label { font-weight: 600; color: var(--label-color); }
    .form-control, .form-select {
        background-color: var(--input-bg);
        border-color: var(--card-border);
        padding: .75rem 1rem; /* Larger padding for a more comfortable feel */
        font-size: 1rem; /* Larger font size */
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--brand-red);
        box-shadow: 0 0 0 3px rgba(165, 42, 42, 0.15);
    }
    .primary-submit-btn {
        background-color: var(--brand-red);
        border-color: var(--brand-red);
        color: #fff;
        font-weight: 600;
        padding: 0.75rem 1.5rem; /* Larger button */
    }
    .primary-submit-btn:hover { background-color: #842222; border-color: #842222; }
    
    .context-box {
        background-color: var(--input-bg);
        border: 1px solid var(--card-border);
        border-left: 4px solid var(--brand-red);
        border-radius: 0.5rem;
        padding: 1.25rem;
        margin-bottom: 2rem;
    }
    .context-box p { margin-bottom: 0.5rem; }
    .context-box blockquote {
        font-style: italic;
        color: var(--label-color);
        padding-left: 1rem;
        border-left: 3px solid #ccc;
        margin-top: 0.5rem;
    }
</style>
@endpush

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Edit Maintenance</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><a href="{{ route('admin.maintenance-appointments.index', ['locale' => app()->getLocale()]) }}"><div class="text-tiny">Maintenance</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Edit</div></li>
            </ul>
        </div>

        <div class="form-card">
            <h4 class="form-card-title"><i class="fas fa-calendar-check"></i> Update Appointment</h4>

            {{-- Context Box --}}
            <div class="context-box">
                <p class="text-muted mb-2">Editing appointment for:</p>
                <p><strong>Customer:</strong> {{ $maintenanceAppointment->contract->user->name }}</p>
                <p><strong>Contract No:</strong> {{ $maintenanceAppointment->contract->contract_number }}</p>
                @if($maintenanceAppointment->problem_description)
                    <hr class="my-3">
                    <p class="mb-1"><strong>Original Problem Description:</strong></p>
                    <blockquote>"{{ $maintenanceAppointment->problem_description }}"</blockquote>
                @endif
            </div>

            <form method="POST" action="{{ route('admin.maintenance-appointments.update', ['locale' => app()->getLocale(), 'maintenance_appointment' => $maintenanceAppointment->id]) }}">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="appointment_date" class="form-label">Appointment Date & Time <span class="text-danger">*</span></label>
                    <input type="datetime-local" class="form-control" id="appointment_date" name="appointment_date" value="{{ old('appointment_date', \Carbon\Carbon::parse($maintenanceAppointment->appointment_date)->format('Y-m-d\TH:i')) }}" required>
                </div>

                <div class="mb-4">
                    <label for="technician_name" class="form-label">Assign Technician</label>
                    <input type="text" class="form-control" id="technician_name" name="technician_name" value="{{ old('technician_name', $maintenanceAppointment->technician_name) }}" placeholder="e.g., John Doe">
                </div>
                
                <div class="mb-4">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Pending Admin Review" {{ old('status', $maintenanceAppointment->status) == 'Pending Admin Review' ? 'selected' : '' }}>Pending Admin Review</option>
                        <option value="Scheduled" {{ old('status', $maintenanceAppointment->status) == 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="Pending Customer Confirmation" {{ old('status', $maintenanceAppointment->status) == 'Pending Customer Confirmation' ? 'selected' : '' }}>Pending Customer Confirmation</option>
                        <option value="Confirmed by Customer" {{ old('status', $maintenanceAppointment->status) == 'Confirmed by Customer' ? 'selected' : '' }}>Confirmed by Customer</option>
                        <option value="Completed" {{ old('status', $maintenanceAppointment->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                        <option value="Canceled" {{ old('status', $maintenanceAppointment->status) == 'Canceled' ? 'selected' : '' }}>Canceled</option>
                    </select>
                </div>
                
                <div class="d-flex justify-content-end border-top pt-4 mt-3">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn primary-submit-btn"><i class="fas fa-save me-1"></i> Update Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
