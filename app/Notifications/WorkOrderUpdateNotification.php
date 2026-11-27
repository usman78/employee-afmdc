<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WorkOrderUpdateNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly int $workOrderId, private readonly string $message) {}

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return ['message' => $this->message, 'work_order_id' => $this->workOrderId];
    }
}
