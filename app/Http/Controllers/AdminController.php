<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Contract;
use App\Models\MaintenanceAppointment;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class AdminController extends Controller
{
    // ... (Your other methods like index(), brands(), categories() remain unchanged) ...
    public function index($locale)
    {

        // Optimize: Use single query with selectRaw for multiple counts
        $stats = DB::select('
            SELECT 
                (SELECT COUNT(*) FROM products) as total_products,
                (SELECT COUNT(*) FROM categories) as total_categories,
                (SELECT COUNT(*) FROM brands) as total_brands,
                (SELECT COUNT(*) FROM users) as total_users,
                (SELECT COUNT(*) FROM contracts WHERE warranty_end_date >= ?) as active_contracts
        ', [now()]);

        $totalProducts = $stats[0]->total_products ?? 0;
        $totalCategories = $stats[0]->total_categories ?? 0;
        $totalBrands = $stats[0]->total_brands ?? 0;
        $totalUsers = $stats[0]->total_users ?? 0;
        $activeContracts = $stats[0]->active_contracts ?? 0;

        // 2. Fetch New Quote Requests (assuming new requests are from the last 7 days)
        // Removed duplicate query - using $newQuoteRequestsCount below

        // 3. Fetch Upcoming Maintenance (appointments in the next 30 days)
        $upcomingMaintenance = MaintenanceAppointment::where('appointment_date', '>=', now())
            ->where('appointment_date', '<=', now()->addDays(30))
            ->count();

        // 4. Fetch Warranties Expiring Soon (in the next 60 days)
        $expiringWarranties = Contract::whereBetween('warranty_end_date', [now(), now()->addDays(60)])->count();

        // Query for new contracts this month
        $newContractsThisMonth = Contract::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $contractStatusData = [$activeContracts, $expiringWarranties, $newContractsThisMonth]; // Active, Expiring, New this month

        $newQuoteRequestsCount = Contact::where('created_at', '>=', now()->subDays(7))->count();
        $newQuoteRequests = $newQuoteRequestsCount; // Reuse same value for compatibility
        // Optimize: Limit columns to only what's needed
        $recentQuotes = Contact::select(['id', 'name', 'email', 'created_at'])
            ->latest()
            ->take(5)
            ->get();

        $websiteVisitsRaw = DB::table('website_visits')
            ->select(DB::raw('DATE(visited_at) as date'), DB::raw('count(*) as count'))
            ->where('visited_at', '>=', now()->subDays(30))
            ->groupBy(DB::raw('DATE(visited_at)'))
            ->orderBy(DB::raw('DATE(visited_at)'))
            ->pluck('count', 'date')
            ->toArray();

        $websiteVisitsData = [];
        $today = now();

        for ($i = 29; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i)->toDateString();
            $websiteVisitsData[] = $websiteVisitsRaw[$date] ?? 0;
        }

        $pendingMaintenanceCount = MaintenanceAppointment::where('status', 'Pending Admin Review')->count();

        // Optimize: Select only needed columns
        $nextAppointment = MaintenanceAppointment::where('status', 'Confirmed by Customer')
            ->where('appointment_date', '>=', now())
            ->select(['id', 'appointment_date', 'status'])
            ->orderBy('appointment_date', 'asc')
            ->first();

        $daysRemaining = null;
        $progressPercentage = 0;
        if ($nextAppointment) {

        }

        // Optimize: Select only needed columns
        $recentMaintenanceRequests = MaintenanceAppointment::where('status', 'Pending Admin Review')
            ->with(['contract:id,user_id,contract_number', 'contract.user:id,name'])
            ->select(['id', 'contract_id', 'appointment_date', 'status', 'created_at'])
            ->latest()
            ->take(5)
            ->get();

        // =====================================================================
        // START: NEW LOGIC FOR UPCOMING SCHEDULED MAINTENANCE
        // =====================================================================

        $upcomingScheduledMaintenances = collect();
        // Optimize: Select only needed columns
        $activeContractsWithFrequency = Contract::with('user:id,name')
            ->select(['id', 'user_id', 'maintenance_frequency_value', 'maintenance_frequency_unit', 'warranty_start_date', 'last_maintenance_date', 'warranty_end_date'])
            ->whereNotNull('maintenance_frequency_value')
            ->whereNotNull('maintenance_frequency_unit')
            ->where('warranty_end_date', '>', now())
            ->get();

        foreach ($activeContractsWithFrequency as $contract) {
            $baseDate = $contract->last_maintenance_date ?? $contract->warranty_start_date;
            if (! $baseDate) {
                continue;
            }

            $nextDate = Carbon::parse($baseDate);

            // Calculate the next date until it's in the future
            while ($nextDate->isPast()) {
                $nextDate->add($contract->maintenance_frequency_value, $contract->maintenance_frequency_unit);
            }

            // Ensure the next maintenance is before the contract expires
            if ($nextDate->isBefore($contract->warranty_end_date)) {
                $upcomingScheduledMaintenances->push([
                    'customer_name' => $contract->user->name,
                    'contract_number' => $contract->contract_number,
                    'next_date' => $nextDate,
                    'days_remaining' => now()->diffInDays($nextDate, false),
                    'hours_remaining' => now()->diffInHours($nextDate, false), // <-- ADD THIS LINE

                ]);
            }
        }

        // Sort by the soonest date and take the top 5 for the list
        $sortedMaintenances = $upcomingScheduledMaintenances->sortBy('next_date')->take(5);

        // Prepare data for the bar chart (services due in the next 4 weeks)
        $maintenanceScheduleChartData = [0, 0, 0, 0];
        $maintenanceScheduleChartLabels = ['This Week', 'Next Week', 'Week 3', 'Week 4'];

        foreach ($upcomingScheduledMaintenances as $maintenance) {
            if ($maintenance['days_remaining'] < 7) {
                $maintenanceScheduleChartData[0]++;
            } elseif ($maintenance['days_remaining'] < 14) {
                $maintenanceScheduleChartData[1]++;
            } elseif ($maintenance['days_remaining'] < 21) {
                $maintenanceScheduleChartData[2]++;
            } elseif ($maintenance['days_remaining'] < 28) {
                $maintenanceScheduleChartData[3]++;
            }
        }

        // =====================================================================
        // END: NEW LOGIC
        // =====================================================================

        return view('admin.index', compact(
            'newQuoteRequestsCount',
            'recentQuotes',

            'activeContracts',
            'newQuoteRequests',
            'upcomingMaintenance',
            'expiringWarranties',
            'websiteVisitsData',
            'contractStatusData', 'totalProducts',
            'totalCategories',
            'totalBrands',
            'totalUsers',
            'pendingMaintenanceCount',

            'nextAppointment',

            'recentMaintenanceRequests',

            'daysRemaining',

            'progressPercentage',
            'sortedMaintenances', // <-- ADD THIS
            'maintenanceScheduleChartData', // <-- ADD THIS
            'maintenanceScheduleChartLabels' // <-- ADD THIS

        ));
    }

    // =====================================================================
    // === OLD METHODS MOVED TO DEDICATED CONTROLLERS =====================
    // =====================================================================
    // Brands, Categories, Slides, Contacts methods have been moved to:
    // - app/Http/Controllers/Admin/BrandController.php
    // - app/Http/Controllers/Admin/CategoryController.php
    // - app/Http/Controllers/Admin/SlideController.php
    // - app/Http/Controllers/Admin/ContactController.php
    // =====================================================================

    // =====================================================================
    // === PRODUCT MANAGEMENT METHODS MOVED TO ProductController ==========
    // =====================================================================
    // All product management methods have been moved to:
    // - app/Http/Controllers/Admin/ProductController.php
    // - app/Services/ProductService.php
    // =====================================================================

    public function getNotificationCounts($locale)
    {
        $newQuoteRequestsCount = Contact::where('created_at', '>=', now()->subDays(7))->count();
        $pendingMaintenanceCount = MaintenanceAppointment::where('status', 'Pending Admin Review')->count();
        $expiringWarrantiesCount = Contract::whereBetween('warranty_end_date', [now(), now()->addDays(60)])->count();
        $totalUnreadNotifications = $newQuoteRequestsCount + $pendingMaintenanceCount + $expiringWarrantiesCount;

        // You might also want to include the recent requests if you plan to update the dropdown list dynamically
        $recentPendingMaintenanceRequests = MaintenanceAppointment::where('status', 'Pending Admin Review')
            ->with('contract.user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) { // Format for easier JS consumption
                return [
                    'title' => 'Maint. Request from '.$item->contract->user->name,
                    'text' => 'Contract: '.$item->contract->contract_number.' - Date: '.Carbon::parse($item->appointment_date)->format('M d, Y'),
                ];
            });

        return Response::json([
            'newQuoteRequestsCount' => $newQuoteRequestsCount,
            'pendingMaintenanceCount' => $pendingMaintenanceCount,
            'expiringWarrantiesCount' => $expiringWarrantiesCount,
            'totalUnreadNotifications' => $totalUnreadNotifications,
            'recentPendingMaintenanceRequests' => $recentPendingMaintenanceRequests,
        ]);
    }

    /**
     * Mark contacts as read
     */
    public function markContactsAsRead(Request $request, $locale)
    {
        session(['contacts_last_read_at' => now()]);

        return response()->json(['status' => 'success']);
    }

    /**
     * Search functionality (if needed, can be moved to a SearchService later)
     */
    public function search(Request $request, $locale)
    {
        // TODO: Implement search functionality or move to SearchService
        // This is a placeholder - implement based on your requirements
        return redirect()->back();
    }

    // =====================================================================
    // === ORDERS MANAGEMENT METHODS =====================================
    // =====================================================================
    // TODO: These methods need to be implemented or moved to OrderController
    // If Orders functionality is not needed, remove these routes from web.php
    // =====================================================================

    /**
     * Display a listing of orders
     */
    public function orders($locale)
    {
        // TODO: Implement orders listing
        // This is a placeholder - implement based on your requirements
        return redirect()->back()->with('info', 'Orders functionality not yet implemented');
    }

    /**
     * Display order details
     */
    public function order_details($locale, $order_id)
    {
        // TODO: Implement order details
        // This is a placeholder - implement based on your requirements
        return redirect()->back()->with('info', 'Order details functionality not yet implemented');
    }

    /**
     * Update order status
     */
    public function update_order_status(Request $request, $locale)
    {
        // TODO: Implement order status update
        // This is a placeholder - implement based on your requirements
        return redirect()->back()->with('info', 'Order status update functionality not yet implemented');
    }

    /**
     * Search orders
     */
    public function search_order(Request $request, $locale)
    {
        // TODO: Implement order search
        // This is a placeholder - implement based on your requirements
        return redirect()->back()->with('info', 'Order search functionality not yet implemented');
    }
}
