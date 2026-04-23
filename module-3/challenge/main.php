<?php
declare(strict_types=1);

require_once __DIR__ . '/app/Interfaces/NotificationChannel.php';
require_once __DIR__ . '/app/Enums/NotificationChannels.php';
require_once __DIR__ . '/app/Models/User.php';
require_once __DIR__ . '/app/Models/Notification.php';
require_once __DIR__ . '/app/Models/OffBoardingNotification.php';
require_once __DIR__ . '/app/Models/WelcomeNotification.php';
require_once __DIR__ . '/app/Traits/HasTimestamp.php';
require_once __DIR__ . '/app/Channels/EmailChannel.php';
require_once __DIR__ . '/app/Channels/SlackChannel.php';
require_once __DIR__ . '/app/Channels/SmsChannel.php';
require_once __DIR__ . '/app/Actions/Dispatcher.php';

use App\Actions\Dispatcher;
use App\Models\User;
use App\Models\Notification;
use App\Enums\NotificationChannels;
use App\Models\OffBoardingNotification;
use App\Models\WelcomeNotification;

$user = new User('kolade', 'kolade@gmail.com');
$notification1 = new WelcomeNotification('Welcome to the team🥳');
$notification2 = new OffBoardingNotification('You have been offboarded');
$dispatchers = [new Dispatcher($notification1, $user), new Dispatcher($notification2, $user)];

foreach ($dispatchers as $dispatcher) {
    try {
        $dispatcher->dispatch();
    } catch (Exception $e) {
        echo $e->getMessage() . PHP_EOL;
    }
}
var_dump($user->getMail());