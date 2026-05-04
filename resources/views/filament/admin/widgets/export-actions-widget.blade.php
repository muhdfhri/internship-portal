<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex-1">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <x-heroicon-o-arrow-down-tray class="w-5 h-5 text-primary-600" />
                    Pusat Ekspor Laporan
                </h2>
                <p class="text-sm text-gray-500 mt-1">Unduh data pengajuan dan pendaftaran dalam format PDF atau Excel.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <!-- Export Pendaftaran -->
                <div class="flex flex-col gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Pendaftaran
                        Program</span>
                    <div class="flex gap-2">
                        <x-filament::button color="success" icon="heroicon-m-document-text" tag="a"
                            href="{{ route('admin.export.pdf', ['type' => 'pendaftaran']) }}" target="_blank" size="sm">
                            PDF
                        </x-filament::button>
                        <x-filament::button color="info" icon="heroicon-m-table-cells" tag="a"
                            href="{{ route('admin.export.excel', ['type' => 'pendaftaran']) }}" size="sm">
                            Excel
                        </x-filament::button>
                    </div>
                </div>

                <div class="w-px h-10 bg-gray-200 dark:bg-gray-700 hidden md:block"></div>

                <!-- Export Pengajuan Mandiri -->
                <div class="flex flex-col gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Pengajuan Mandiri</span>
                    <div class="flex gap-2">
                        <x-filament::button color="success" icon="heroicon-m-document-text" tag="a"
                            href="{{ route('admin.export.pdf', ['type' => 'pengajuan']) }}" target="_blank" size="sm">
                            PDF
                        </x-filament::button>
                        <x-filament::button color="info" icon="heroicon-m-table-cells" tag="a"
                            href="{{ route('admin.export.excel', ['type' => 'pengajuan']) }}" size="sm">
                            Excel
                        </x-filament::button>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>