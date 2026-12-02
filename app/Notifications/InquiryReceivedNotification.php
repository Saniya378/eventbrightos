<?php

namespace App\Notifications;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InquiryReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly Inquiry $inquiry)
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'inquiry_id' => $this->inquiry->id,
            'name' => $this->inquiry->name,
            'phone' => $this->inquiry->phone,
            'event_type' => $this->inquiry->event_type,
            'event_location' => $this->inquiry->event_location,
            'event_date' => $this->inquiry->event_date,
            'message' => "New consultation inquiry from {$this->inquiry->name} ({$this->inquiry->event_type} - {$this->inquiry->event_location}).",
        ];
    }
}
