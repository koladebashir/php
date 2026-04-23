<?php

declare(strict_types=1);

namespace App\Channels;

use App\Enums\NotificationChannels;
use App\Interfaces\NotificationChannel;
use App\Models\User;
use App\Traits\HasTimestamp;

class SlackChannel implements NotificationChannel
{
    use HasTimestamp;

    public function send(User $recipient, string $message): void
    {
        $recipient->addToMailbox('[Slack] ' . $message);
        $this->log(NotificationChannels::Slack->value, $recipient);
    }
}
