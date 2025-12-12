<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Report;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // <-- Add this
use Illuminate\Support\Facades\Storage; // <-- Add this

class UserController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // This line ensures the locale-setting code from the parent Controller runs
        parent::__construct();

        // User authentication middleware
        $this->middleware('auth')->except(['servicePage']);
    }

    public function index(Request $request, $locale, ?Contract $contract = null)
    {
        $user = Auth::user();

        // Fetch all contracts for the dropdown selector
        $allContracts = Contract::where('user_id', $user->id)
            ->with(['product', 'reports'])
            ->orderBy('created_at', 'desc')
            ->get();

        // If no specific contract is requested via URL, or if no contracts exist,
        // default to the latest one.
        if (! $contract || ! $allContracts->contains($contract)) {
            $contract = $allContracts->first();
        }

        // If a specific contract is loaded, ensure it belongs to the authenticated user.
        if ($contract && $contract->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        // --- The rest of your logic remains the same, using the determined $contract ---
        $maintenanceCounts = [];
        $monthLabels = [];
        $nextAppointment = null;

        if ($contract) {
            $contract->load('maintenanceAppointments'); // Ensure appointments are loaded
            $appointments = $contract->maintenanceAppointments;

            $monthlyData = [];
            for ($i = 11; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $key = $date->format('Y-m');
                $monthlyData[$key] = 0;
                $monthLabels[] = $date->format('M');
            }

            foreach ($appointments as $appointment) {
                if ($appointment->appointment_date) {
                    $key = Carbon::parse($appointment->appointment_date)->format('Y-m');
                    if (array_key_exists($key, $monthlyData)) {
                        $monthlyData[$key]++;
                    }
                }
            }
            $maintenanceCounts = array_values($monthlyData);

            $nextAppointment = $contract->maintenanceAppointments()
                ->where('status', 'Confirmed by Customer')
                ->where('appointment_date', '>=', now())
                ->orderBy('appointment_date', 'asc')
                ->first();
        }

        // Pass all necessary data to the view, including the list of all contracts
        return view('user.index', compact('user', 'contract', 'allContracts', 'maintenanceCounts', 'monthLabels', 'nextAppointment'));
    }

    // === NEW: METHOD FOR "ALL CONTRACTS" PAGE ===
    public function contracts()
    {
        $user = Auth::user();
        $contracts = Contract::where('user_id', $user->id)
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->paginate(5); // Paginate for users with many contracts

        return view('user.contracts', compact('contracts'));
    }

    // === NEW: METHOD FOR "ACCOUNT DETAILS" PAGE ===
    public function accountDetails()
    {
        $user = Auth::user();

        return view('user.details', compact('user'));
    }

    // === NEW: METHOD TO UPDATE USER PROFILE ===
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */ // <-- THIS IS THE FIX
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
        ]);

        // No more "undefined method" warning on update()
        $user->update($request->only('name', 'email'));

        return redirect()->back()->with('profile_status', 'Profile information updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User $user */ // <-- THIS IS THE FIX
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match.']);
        }

        $user->password = Hash::make($request->new_password);

        // No more "undefined method" warning on save()
        $user->save();

        return redirect()->back()->with('password_status', 'Password updated successfully!');
    }

    public function servicePage($locale, $slug)
    {
        // Temporarily disable digital-summary page (not ready yet)
        if ($slug === 'digital-summary') {
            abort(404);
        }

        // View path includes 'pages.' to search in the correct directory
        $viewPath = 'pages.services.'.$slug;

        // Check if the view file exists at the new correct path
        if (view()->exists($viewPath)) {
            return view($viewPath);
        }

        // If no matching view is found, show a 404 error page.
        abort(404);
    }

    // === NEW: METHOD FOR SECURE REPORT DOWNLOAD ===
    public function downloadReport($locale, Report $report)
    {
        // Security Check: Ensure the logged-in user owns this report's contract
        if ($report->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Securely stream the download from storage
        return Storage::disk('public')->download($report->file_path, $report->title.'.'.$report->file_type);
    }

    public function reports($locale)
    {
        $user = Auth::user();

        // Fetch all reports belonging to the user, newest first
        $reports = Report::where('user_id', $user->id)
            ->with('contract') // Eager load contract info
            ->orderBy('report_date', 'desc')
            ->paginate(10); // Paginate the results

        return view('user.reports', compact('user', 'reports'));
    }
}
