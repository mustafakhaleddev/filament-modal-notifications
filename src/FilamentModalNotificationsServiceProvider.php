<?php

namespace Wezlo\FilamentModalNotifications;

use Filament\Notifications\Notification;
use Livewire\Component;
use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Wezlo\FilamentModalNotifications\Livewire\ModalNotifications;

use function Livewire\before;
use function Livewire\store;

class FilamentModalNotificationsServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-modal-notifications';

    public function configurePackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasConfigFile()
            ->hasViews();
    }

    public function packageBooted(): void
    {
        Livewire::component('filament-modal-notifications', ModalNotifications::class);

        if (! Notification::hasMacro('asModal')) {
            Notification::macro('asModal', function (bool $condition = true): Notification {
                /** @var Notification $this */
                if (! $condition) {
                    return $this;
                }

                return ModalNotification::fromNotification($this);
            });
        }

        before('dehydrate', function (Component $component): void {
            if (! Livewire::isLivewireRequest()) {
                return;
            }

            if (store($component)->has('redirect')) {
                return;
            }

            if (count(session()->get(ModalNotification::SESSION_KEY) ?? []) <= 0) {
                return;
            }

            $component->dispatch(ModalNotification::DISPATCH_EVENT);
        });
    }
}
