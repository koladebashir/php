<?php
declare(strict_types=1);

namespace App\Traits;

use App\Models\User;

trait HasTimestamp {
    private string $createdAt;
    private string $updatedAt;

    public function getTimestamp() : string {
        return $this->updatedAt;
    }

    public function setTimestamp() : void {
        $this->createdAt = date('c');
        $this->updatedAt = date('c');
    }

    public function log(string $channel, User $recipient) : void {
        $this->setTimestamp();
        echo "Notification sent at [{$this->getTimestamp()}] through <{$channel}> to recipient: {$recipient}" . PHP_EOL;
    }
}