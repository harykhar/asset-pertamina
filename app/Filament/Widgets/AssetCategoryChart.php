<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\ChartWidget;

class AssetCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Jumlah Unit per Kategori';
    protected static ?int $sort = 3;
    
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        // Menghitung jumlah aset untuk tiap kategori
        $categories = Category::withCount('assets')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total Unit',
                    'data' => $categories->pluck('assets_count')->toArray(),
                    'backgroundColor' => '#00549B', // Biru Pertamina
                ],
            ],
            'labels' => $categories->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y', // Bar horizontal agar nama kategori tidak terpotong
        ];
    }
}