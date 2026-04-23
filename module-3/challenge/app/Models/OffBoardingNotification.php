<?php
declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationChannels;
use App\Interfaces\NotificationChannel;
use App\Models\Notification;

class OffBoardingNotification extends Notification {

    public function __construct(string $message) {
        $this->channels = [NotificationChannels::Email, NotificationChannels::SMS];
        parent::__construct($message);
    }
}