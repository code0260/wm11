<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\MaintenanceAppointment;
use Illuminate\Http\Request;

class MaintenanceAppointmentController extends Controller
{
    public function index($locale)
    {
        // Get all appointments, and load the related contract and user data
        // Order them by the closest appointment date first.
        // Optimize: Eager load all relationships to prevent N+1 queries
        $appointments = MaintenanceAppointment::with(['contract.user', 'contract.product'])
            ->orderBy('appointment_date', 'asc')
            ->paginate(20);

        return view('admin.maintenance.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new maintenance appointment.
     */
    // ✅ CORRECTED: Added $locale as the first argument
    public function create($locale, Contract $contract)
    {
        return view('admin.maintenance.create', compact('contract'));
    }

    /**
     * Store a newly created maintenance appointment in storage.
     */
    // ✅ CORRECTED: Added $locale as the second argument after Request
    public function store(Request $request, $locale, Contract $contract)
    {
        $request->validate([
            'appointment_date' => 'required|date',
            'technician_name' => 'nullable|string|max:255',
            'status' => 'required|string',
        ]);

        $contract->maintenanceAppointments()->create([
            'appointment_date' => $request->appointment_date,
            'technician_name' => $request->technician_name,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.users.show', ['locale' => $locale, 'user' => $contract->user_id])->with('success', 'Maintenance appointment scheduled successfully.');
    }

    /**
     * Show the form for editing the specified maintenance appointment.
     */
    // ✅ CORRECTED: Added $locale as the first argument
    public function edit($locale, MaintenanceAppointment $maintenanceAppointment)
    {
        return view('admin.maintenance.edit', compact('maintenanceAppointment'));
    }

    /**
     * Update the specified maintenance appointment in storage.
     */
    // ✅ CORRECTED: Added $locale as the second argument after Request
    public function update(Request $request, $locale, MaintenanceAppointment $maintenanceAppointment)
    {
        $request->validate([
            'appointment_date' => 'required|date',
            'technician_name' => 'nullable|string|max:255',
            'status' => 'required|string',
        ]);

        $maintenanceAppointment->update($request->only([
            'appointment_date',
            'technician_name',
            'status',
        ]));

        $contract = $maintenanceAppointment->contract;

        return redirect()->route('admin.users.show', ['locale' => $locale, 'user' => $contract->user_id])->with('success', 'Maintenance appointment updated successfully.');
    }

    /**
     * Remove the specified maintenance appointment from storage.
     */
    // ✅ CORRECTED: Added $locale as the first argument
    public function destroy($locale, MaintenanceAppointment $maintenanceAppointment)
    {
        $contract = $maintenanceAppointment->contract;
        $maintenanceAppointment->delete();

        return redirect()->route('admin.users.show', ['locale' => $locale, 'user' => $contract->user_id])->with('success', 'Maintenance appointment deleted successfully.');
    }
}
