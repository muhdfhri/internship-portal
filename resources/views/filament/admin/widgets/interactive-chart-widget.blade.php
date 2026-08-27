@php
    use Filament\Support\Facades\FilamentView;

    $color = $this->getColor();
    $heading = $this->getHeading();
    $description = $this->getDescription();
    $filters = $this->getFilters();
@endphp

<x-filament-widgets::widget class="fi-wi-chart">
    <x-filament::section :description="$description">
        <x-slot name="heading">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        @if($chartType === 'line')
                            <x-heroicon-o-presentation-chart-line class="w-5 h-5 text-primary-600" />
                            <span>Grafik Garis Tren Aktivitas Magang</span>
                        @elseif($chartType === 'bar')
                            <x-heroicon-o-chart-bar class="w-5 h-5 text-success-600" />
                            <span>Diagram Batang Perbandingan Pendaftar</span>
                        @else
                            <x-heroicon-o-chart-pie class="w-5 h-5 text-warning-600" />
                            <span>Diagram Lingkaran Proporsi Status</span>
                        @endif
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">Visualisasi interaktif data pendaftaran & pengajuan magang.</p>
                </div>

                <!-- Controls Strip: Chart Type Switcher Buttons + Period Filter -->
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Chart Type Switcher Buttons -->
                    <div class="inline-flex rounded-xl bg-gray-100 dark:bg-gray-800 p-1 border border-gray-200 dark:border-gray-700 shadow-inner">
                        <button type="button" wire:click="$set('chartType', 'line')"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all flex items-center gap-1.5 {{ $chartType === 'line' ? 'bg-white dark:bg-gray-700 text-[#03305C] shadow-sm font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900' }}">
                            <x-heroicon-m-presentation-chart-line class="w-4 h-4" />
                            <span>Garis</span>
                        </button>
                        <button type="button" wire:click="$set('chartType', 'bar')"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all flex items-center gap-1.5 {{ $chartType === 'bar' ? 'bg-white dark:bg-gray-700 text-emerald-600 shadow-sm font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900' }}">
                            <x-heroicon-m-chart-bar class="w-4 h-4" />
                            <span>Batang</span>
                        </button>
                        <button type="button" wire:click="$set('chartType', 'pie')"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all flex items-center gap-1.5 {{ $chartType === 'pie' ? 'bg-white dark:bg-gray-700 text-amber-600 shadow-sm font-bold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900' }}">
                            <x-heroicon-m-chart-pie class="w-4 h-4" />
                            <span>Lingkaran</span>
                        </button>
                    </div>

                    <!-- Period Filter Select -->
                    @if ($filters)
                        <x-filament::input.wrapper inline-prefix wire:target="filter" class="w-max">
                            <x-filament::input.select inline-prefix wire:model.live="filter">
                                @foreach ($filters as $value => $label)
                                    <option value="{{ $value }}">
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    @endif
                </div>
            </div>
        </x-slot>

        <!-- Canvas Container with wire:key for instant type destruction & rebuild -->
        <div wire:key="chart-wrapper-{{ $chartType }}-{{ $filter }}" class="pt-2">
            <div
                @if (FilamentView::hasSpaMode())
                    x-load="visible"
                @else
                    x-load
                @endif
                x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('chart', 'filament/widgets') }}"
                wire:ignore
                x-data="chart({
                            cachedData: @js($this->getCachedData()),
                            options: @js($this->getOptions()),
                            type: @js($this->getType()),
                        })"
                @class([
                    match ($color) {
                        'gray' => null,
                        default => 'fi-color-custom',
                    },
                    is_string($color) ? "fi-color-{$color}" : null,
                ])
            >
                <canvas
                    x-ref="canvas"
                    style="max-height: 300px;"
                ></canvas>

                <span x-ref="backgroundColorElement" class="text-gray-100 dark:text-gray-800"></span>
                <span x-ref="borderColorElement" class="text-gray-400"></span>
                <span x-ref="gridColorElement" class="text-gray-200 dark:text-gray-800"></span>
                <span x-ref="textColorElement" class="text-gray-500 dark:text-gray-400"></span>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
