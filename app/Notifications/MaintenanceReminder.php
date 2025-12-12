<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Contract;
use App\Models\User;

class MaintenanceReminder extends Notification implements ShouldQueue
{
    use Queueable;

    protected $contract;
    protected $recipient;
    protected $type;

    public function __construct(Contract $contract, User $recipient, string $type)
    {
        $this->contract = $contract;
        $this->recipient = $recipient;
        $this->type = $type;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Add 'database' here if needed
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = '';
        $greeting = '';
        $messageLine1 = '';
        $messageLine2 = '';
        $actionUrl = '';

        if ($this->type === 'customer') {
            $subject = 'Upcoming Maintenance Reminder for your Elevator!';
            $greeting = 'Dear ' . $this->recipient->name . ',';
            $messageLine1 = 'We would like to remind you that the scheduled maintenance for your elevator under Contract No. ' . $this->contract->contract_number . ' is approaching.';
            $messageLine2 = 'Expected Maintenance Date: ' . $this->contract->next_maintenance_date->format('F d, Y');
            $actionUrl = url('/user/contracts/' . $this->contract->id);
        } elseif ($this->type === 'manager') {
            $subject = 'Upcoming Scheduled Maintenance Reminder - Contract ' . $this->contract->contract_number;
            $greeting = 'Dear Manager,';
            $messageLine1 = 'This is a reminder for the upcoming scheduled maintenance for Contract No. ' . $this->contract->contract_number . '.';
            $messageLine2 = 'Expected Maintenance Date: ' . $this->contract->next_maintenance_date->format('F d, Y') . '. Please ensure it is scheduled with a technician.';
            $actionUrl = url('/admin/contracts/' . $this->contract->id);
        }

        return (new MailMessage)
                    ->subject($subject)
                    ->greeting($greeting)
                    ->line($messageLine1)
                    ->line($messageLine2)
                    ->action('View Contract Details', $actionUrl)
                    ->line('Thank you for choosing our services!');
    }

    /**
     * Get the array representation of the notification.
     * هذه الدالة تحدد البيانات التي ستُحفظ في عمود 'data' بجدول 'notifications'.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'contract_id' => $this->contract->id,
            'contract_number' => $this->contract->contract_number,
            'next_maintenance_date' => $this->contract->next_maintenance_date->format('Y-m-d'),
            'type' => $this->type,
            'message' => ($this->type === 'customer' ? 'Your elevator maintenance is due soon.' : 'Contract maintenance upcoming.'),
            'url' => ($this->type === 'customer' ? url('/user/contracts/' . $this->contract->id) : url('/admin/contracts/' . $this->contract->id)),
        ];
    }
}