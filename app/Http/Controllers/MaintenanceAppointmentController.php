<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceAppointment;
use Illuminate\Http\Request;

class MaintenanceAppointmentController extends Controller
{
    /**
     * Confirms a maintenance appointment.
     *
     * @param  \App\Models\MaintenanceAppointment  $appointment
     * @return \Illuminate\Http\JsonResponse
     */
    public function confirm(MaintenanceAppointment $appointment)
    {
        // Add authorization check to ensure the logged-in user can confirm this
        // For example: if (auth()->user()->id !== $appointment->contract->user_id) { abort(403); }

        $appointment->status = 'Confirmed';
        $appointment->save();

        return response()->json(['success' => true, 'message' => 'Appointment confirmed successfully.']);
    }
}