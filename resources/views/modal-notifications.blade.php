@php
    $plugin = \Wezlo\FilamentModalNotifications\FilamentModalNotificationsPlugin::current();
    $notification = $this->getActiveNotification();
    $actions = $this->getActiveActions();
    $width = $plugin?->getDefaultWidth() ?? \Filament\Support\Enums\Width::Medium;
    $closable = $plugin?->isDefaultClosable() ?? true;
    $modalId = \Wezlo\FilamentModalNotifications\Livewire\ModalNotifications::MODAL_ID;
    $title = $notification?->getTitle();
    $body = $notification?->getBody();
@endphp


<div
    x-data="{}"
    x-init="
        if ($wire.openId) {
            $nextTick(() => $dispatch('open-modal', { id: @js($modalId) }));
        }
    "
    x-on:modal-closed.window="if ($event.detail?.id === @js($modalId)) $wire.dismiss()"
>
    <x-filament::modal
        :id="$modalId"
        :heading="$title"
        :icon="$notification?->getIcon()"
        :icon-color="$notification?->getIconColor()"
        :width="$width"
        :close-button="$closable"
        :close-by-clicking-away="$closable"
        :close-by-escaping="$closable"
        :footer-actions="$actions"
    >
        @if (filled($body))
            <div class="fi-modal-notification-body">
                {!! str($body)->sanitizeHtml() !!}
            </div>
        @endif
    </x-filament::modal>
</div>
