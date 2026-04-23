<?php
declare(strict_types=1);

namespace App\Models;

use App\Enums\NotificationChannels;
use App\Interfaces\NotificationChannel;

abstract class Notification {
    protected array $channels = [];

    public function __construct(protected string $message) {}

    public function getChannels() : array {
        return $this->channels;
    }

    public function getMessage() : string {
        return $this->message;
    }
}