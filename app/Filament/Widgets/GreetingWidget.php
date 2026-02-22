<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class GreetingWidget extends Widget
{
    protected static string $view = 'filament.widgets.greeting-widget';

    protected int | string | array $columnSpan = 'full';

    // Nilai 1 berarti dia akan dipaksa muncul di urutan pertama
    protected static ?int $sort = 1;
}