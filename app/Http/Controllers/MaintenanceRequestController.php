<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Contract;
use App\Models\MaintenanceAppointment;

class MaintenanceRequestController extends Controller
{
    /**
     * Store a new maintenance request from the customer.
     */
    public function store(Request $request)
    {
        $request->validate([
            'problem_description' => 'required|string|min:10',
        ]);

        // Find the user's latest active contract
        $contract = Contract::where('user_id', Auth::id())->latest()->first();

        if (!$contract) {
            return back()->with('error', 'You do not have an active contract to request maintenance for.');
        }

        // Create the new maintenance request with a pending status
        $contract->maintenanceAppointments()->create([
            'problem_description' => $request->problem_description,
            'status' => 'Pending Admin Review', // This is the initial status
            'appointment_date' => null, // The date is null until the admin sets it
        ]);

        return redirect()->back()->with('success', 'Your maintenance request has been submitted successfully. Our team will review it shortly.');
    }

    
    public function confirm($locale, MaintenanceAppointment $appointment)
    {
         if ($appointment->contract->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Update the status to show the customer has confirmed
        $appointment->status = 'Confirmed by Customer';
        $appointment->save();

        return response()->json(['success' => true, 'message' => 'Appointment confirmed successfully.']);
    }
}
