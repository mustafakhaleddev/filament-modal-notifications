<?php

namespace Wezlo\FilamentModalNotifications;

use Filament\Notifications\Notification;

class ModalNotification extends Notification
{
    public const SESSION_KEY = 'filament.modal-notifications';

    public const DISPATCH_EVENT = 'modalNotificationsSent';

    public static function fromNotification(Notification $notification): static
    {
        return static::fromArray($notification->toArray());
    }

    public function send(): static
    {
        session()->push(self::SESSION_KEY, $this->toArray());


        return $this;
    }
}
