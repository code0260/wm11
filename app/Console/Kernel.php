<?php

namespace App\Console;

use App\Models\Contract;
use App\Models\User;
// Ensure models and notifications are imported
use App\Notifications\MaintenanceReminder;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Schedule daily task to check maintenance appointments and send reminders
        $schedule->call(function () {
            // Fetch all contracts with next maintenance date and notification threshold set
            $contracts = Contract::whereNotNull('next_maintenance_date')
                ->whereNotNull('notification_threshold_days')
                ->get();

            foreach ($contracts as $contract) {
                // Since next_maintenance_date is cast to Carbon in the model,
                // there's no need to call Carbon::parse() again.
                // This removes the warning.
                $nextMaintenance = $contract->next_maintenance_date;

                // Check the type of nextMaintenance in case model casting is incomplete or value is null
                // This code section is still important for application safety
                if (! ($nextMaintenance instanceof Carbon)) {
                    try {
                        $nextMaintenance = Carbon::parse($contract->next_maintenance_date);
                    } catch (\Exception $e) {
                        \Log::error("Malformed next_maintenance_date for Contract ID: {$contract->id}. Error: ".$e->getMessage());

                        continue;
                    }
                }

                $threshold = (int) $contract->notification_threshold_days;

                // Check if next maintenance date is exactly the number of days from now according to threshold
                if ($nextMaintenance->isSameDay(Carbon::now()->addDays($threshold))) {
                    // Send reminder to customer
                    $customerUser = $contract->user;
                    if ($customerUser instanceof User) {
                        $customerUser->notify(new MaintenanceReminder($contract, $customerUser, 'customer'));
                        \Log::info("Sent maintenance reminder to customer for Contract ID: {$contract->id}.");
                    }

                    // Send reminder to manager/admin
                    $manager = User::where('utype', 'ADM')->first();
                    if ($manager instanceof User) {
                        $manager->notify(new MaintenanceReminder($contract, $manager, 'manager'));
                        \Log::info("Sent maintenance reminder to manager for Contract ID: {$contract->id}.");
                    }
                }
            }
        })->dailyAt('08:00');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
