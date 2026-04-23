<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationChannels;
use App\Interfaces\NotificationChannel;
use App\Models\Notification;

class WelcomeNotification extends Notification
{
    public function __construct(string $message) {
        $this->channels = [NotificationChannels::Slack, NotificationChannels::Email];
        parent::__construct($message);
    }
}
