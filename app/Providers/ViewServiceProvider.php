<?php

namespace App\Providers;

use App\Models\MaintenanceAppointment; // <-- THIS LINE IS CRUCIAL
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Compose data for the admin layout header
        // Ensure 'admin' refers to your admin layout file (e.g., admin.blade.php)
        View::composer('layouts.admin', function ($view) {
            // Optimize: Use single query with selectRaw for multiple counts
            $sevenDaysAgo = now()->subDays(7);
            $now = now();
            $sixtyDaysFromNow = now()->addDays(60);

            $counts = DB::select("
                SELECT 
                    (SELECT COUNT(*) FROM contacts WHERE created_at >= ?) as new_quotes,
                    (SELECT COUNT(*) FROM maintenance_appointments WHERE status = 'Pending Admin Review') as pending_maintenance,
                    (SELECT COUNT(*) FROM contracts WHERE warranty_end_date BETWEEN ? AND ?) as expiring_warranties
            ", [$sevenDaysAgo, $now, $sixtyDaysFromNow]);

            $newQuoteRequestsCount = $counts[0]->new_quotes ?? 0;
            $pendingMaintenanceCount = $counts[0]->pending_maintenance ?? 0;
            $expiringWarrantiesCount = $counts[0]->expiring_warranties ?? 0;

            // Fetch recent pending maintenance requests for the dropdown list
            // Optimize: Select only needed columns
            $recentPendingMaintenanceRequests = MaintenanceAppointment::where('status', 'Pending Admin Review')
                ->with(['contract:id,user_id,contract_number', 'contract.user:id,name']) // Eager load with specific columns
                ->select(['id', 'contract_id', 'appointment_date', 'status', 'created_at'])
                ->latest()
                ->take(5) // Limit to a few recent ones
                ->get();

            // Calculate total unread notifications for the bell icon badge
            $totalUnreadNotifications = $newQuoteRequestsCount + $pendingMaintenanceCount + $expiringWarrantiesCount;

            $view->with(compact(
                'newQuoteRequestsCount',
                'pendingMaintenanceCount',
                'expiringWarrantiesCount',
                'recentPendingMaintenanceRequests',
                'totalUnreadNotifications'
            ));
        });
    }
}
