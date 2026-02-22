<?php

namespace App\Filament\Widgets;

use App\Models\Asset;
use Filament\Widgets\ChartWidget;

class AssetChart extends ChartWidget
{
    protected static ?string $heading = 'Pantauan Stok Barang';
    protected static ?int $sort = 2;
    
    // Ini kuncinya agar tidak memakan layar penuh
    protected int | string | array $columnSpan = 1; 

    protected function getData(): array
    {
        $assets = Asset::limit(5)->get();

        return [
            'datasets' => [
                [
                    'label' => 'Stok Saat Ini',
                    'data' => $assets->pluck('stock')->toArray(),
                    'backgroundColor' => ['#36A2EB', '#FF6384', '#FFCE56', '#4BC0C0', '#9966FF'],
                ],
            ],
            'labels' => $assets->pluck('item_name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}