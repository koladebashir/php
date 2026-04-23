<?php
declare(strict_types=1);

namespace App\Enums;

enum NotificationChannels : string {
    case Slack = 'slack';
    case Email = 'email';
    case SMS = 'sms';
}