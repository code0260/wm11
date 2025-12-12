@extends('layouts.admin')

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="wg-box">
            <h5>Schedule New Maintenance</h5>
            <p class="text-tiny mb-24">For Contract: {{ $contract->contract_number }} (Customer: {{ $contract->user->name }})</p>

            <form class="form-style-1" method="POST" action="{{ route('admin.contracts.maintenance-appointments.store', $contract->id) }}">
                @csrf
                <fieldset>
                    <label>Appointment Date & Time *</label>
                    <input type="datetime-local" name="appointment_date" required>
                </fieldset>
                <fieldset>
                    <label>Technician Name</label>
                    <input type="text" placeholder="e.g., John Doe" name="technician_name">
                </fieldset>
                <fieldset>
                    <label>Initial Status *</label>
                    <select name="status" required>
                        <option value="Pending Customer Confirmation">Pending Customer Confirmation</option>
                        <option value="Scheduled">Scheduled (Confirmed by Admin)</option>
                        <option value="Completed">Completed</option>
                    </select>
                </fieldset>
                <div class="flex items-center gap20">
                    <button class="tf-button" type="submit">Schedule Appointment</button>
                    <a class="tf-button style-1" href="{{ route('admin.users.show', ['locale' => app()->getLocale(), 'user' => $contract->user_id]) }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection