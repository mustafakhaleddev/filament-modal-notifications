<?php

namespace Wezlo\FilamentModalNotifications;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;

class FilamentModalNotificationsPlugin implements Plugin
{
    protected Width|string|null $defaultWidth = null;

    protected ?bool $defaultClosable = null;

    protected string|Htmlable|null $defaultCloseButtonLabel = null;

    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'filament-modal-notifications';
    }

    public function register(Panel $panel): void
    {
        $panel->renderHook(
            PanelsRenderHook::BODY_END,
            fn (): string => Blade::render('@livewire(\'filament-modal-notifications\')'),
        );
    }

    public function boot(Panel $panel): void {}

    public function defaultWidth(Width|string $width): static
    {
        $this->defaultWidth = $width;

        return $this;
    }

    public function getDefaultWidth(): Width|string
    {
        if ($this->defaultWidth !== null) {
            return $this->defaultWidth;
        }

        $configured = config('filament-modal-notifications.default_width', 'md');

        return Width::tryFrom($configured) ?? $configured;
    }

    public function defaultClosable(bool $condition = true): static
    {
        $this->defaultClosable = $condition;

        return $this;
    }

    public function isDefaultClosable(): bool
    {
        if ($this->defaultClosable !== null) {
            return $this->defaultClosable;
        }

        return (bool) config('filament-modal-notifications.default_closable', true);
    }

    public function defaultCloseButtonLabel(string|Htmlable $label): static
    {
        $this->defaultCloseButtonLabel = $label;

        return $this;
    }

    public function getDefaultCloseButtonLabel(): string|Htmlable
    {
        if ($this->defaultCloseButtonLabel !== null) {
            return $this->defaultCloseButtonLabel;
        }

        return config('filament-modal-notifications.default_close_label', 'Close');
    }

    public static function current(): ?static
    {
        try {
            return filament()->getCurrentOrDefaultPanel()->getPlugin('filament-modal-notifications');
        } catch (\Throwable) {
            return null;
        }
    }
}
