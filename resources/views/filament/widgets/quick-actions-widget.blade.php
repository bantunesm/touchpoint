<x-filament-widgets::widget>
    <form wire:submit="create">
        {{ $this->form }}
        <div class="mt-3 flex justify-end">
            <x-filament::button type="submit" icon="heroicon-o-plus">
                Créer
            </x-filament::button>
        </div>
    </form>
</x-filament-widgets::widget>
