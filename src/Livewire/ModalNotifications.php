<?php

namespace Wezlo\FilamentModalNotifications\Livewire;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;
use Wezlo\FilamentModalNotifications\FilamentModalNotificationsPlugin;
use Wezlo\FilamentModalNotifications\ModalNotification;

class ModalNotifications extends Component
{
    public const MODAL_ID = 'filament-modal-notifications-modal';

    /**
     * Pending notifications waiting to be shown, keyed by notification id.
     *
     * @var array<string, array<string, mixed>>
     */
    public array $queue = [];

    public ?string $openId = null;

    public function mount(): void
    {
        $this->drainSession();
        $this->openNext();
    }

    #[On(ModalNotification::DISPATCH_EVENT)]
    public function onModalNotificationsSent(): void
    {
        $this->drainSession();
        $this->openNext();
    }

    public function dismiss(): void
    {
        if (filled($this->openId)) {
            unset($this->queue[$this->openId]);
            $this->openId = null;
        }

        $this->openNext();
    }

    protected function drainSession(): void
    {
        foreach (session()->pull(ModalNotification::SESSION_KEY) ?? [] as $payload) {
            if (! is_array($payload)) {
                continue;
            }

            $id = $payload['id'] ?? null;

            if (! is_string($id) || $id === '') {
                continue;
            }

            $this->queue[$id] = $payload;
        }
    }

    protected function openNext(): void
    {
        if (filled($this->openId)) {
            return;
        }

        if (empty($this->queue)) {
            return;
        }

        $this->openId = array_key_first($this->queue);

        $this->js("\$dispatch('open-modal', { id: '" . self::MODAL_ID . "' })");
    }

    public function getActiveNotification(): ?Notification
    {
        if (blank($this->openId)) {
            return null;
        }

        $payload = $this->queue[$this->openId] ?? null;

        if (! is_array($payload)) {
            return null;
        }

        return Notification::fromArray($payload);
    }

    public function getActiveActions(): array
    {
        $notification = $this->getActiveNotification();

        if (! $notification) {
            return [];
        }

        $actions = $notification->getActions();

        if (filled($actions)) {
            return $actions;
        }

        $plugin = FilamentModalNotificationsPlugin::current();
        $label = $plugin?->getDefaultCloseButtonLabel() ?? 'Close';

        return [
            Action::make('close')
                ->label($label)
                ->color('gray')
                ->close(),
        ];
    }

    public function render(): View
    {
        return view('filament-modal-notifications::modal-notifications');
    }
}
