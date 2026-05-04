<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\Widget;

class ExportActionsWidget extends Widget
{
    protected static string $view = 'filament.admin.widgets.export-actions-widget';
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';
}
