<x-filament-panels::page>

        @livewire('deployment-overview', ['category_id_value' => $category_id])
        {{ $this->table }}

</x-filament-panels::page>
