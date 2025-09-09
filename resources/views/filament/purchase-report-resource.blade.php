<x-filament::page>
    {{-- Filter Form --}}
    <div class="space-y-4">
        {{ $this->form }}
    </div>

    {{-- Table + Export Buttons --}}
    <div class="mt-6">
        <div class="flex items-center justify-end space-x-4 mb-4">
            {{-- Export Buttons (Livewire actions) --}}
            <x-filament::button
                wire:click="exportExcel"
                color="success"
                icon="heroicon-o-document-arrow-down"
            >
                Export Excel
            </x-filament::button>

            <x-filament::button
                wire:click="exportPdf"
                color="danger"
                icon="heroicon-o-document-arrow-down"
            >
                Export PDF
            </x-filament::button>
        </div>

        {{-- Table --}}
        {{ $this->table }}
    </div>
</x-filament::page>
