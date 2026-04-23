<?php
declare(strict_types=1);

namespace App\Actions;

use App\Channels\EmailChannel;
use App\Channels\SlackChannel;
use App\Channels\SmsChannel;
use App\Enums\NotificationChannels;
use App\Interfaces\NotificationChannel;
use App\Models\Notification;
use App\Models\User;

class Dispatcher {

    public function __construct(
        private Notification $notification,
        private User $recipient
    ) {}

    public function dispatch() : void {
        $channels = $this->resolveChannels($this->notification);
        
        if (count($channels) === 0) {
            throw new \RuntimeException('Notification has no channels');
        }

        foreach ($channels as $channel) {
            $channelObject = $this->createChannel($channel);
            $channelObject->send($this->recipient, $this->notification->getMessage());
        }
    } 

    private function resolveChannels(Notification $notification) : array {
        return $notification->getChannels();
    }

    private function createChannel(NotificationChannels $notificationChannel) : NotificationChannel {
        return match ($notificationChannel) {
            NotificationChannels::Slack => new SlackChannel(),
            NotificationChannels::Email => new EmailChannel(),
            NotificationChannels::SMS => new SmsChannel,
        };
    }
}