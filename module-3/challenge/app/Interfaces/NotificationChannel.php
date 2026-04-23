<?php
declare(strict_types=1);

namespace App\Interfaces;

use App\Models\Notification;
use App\Models\User;

interface NotificationChannel {
    public function send(User $recipient, string $message) : void;
}