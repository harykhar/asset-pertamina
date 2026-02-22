<?php

namespace App\Filament\Widgets;

use App\Models\AssetRequest;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class AssetActivityChart extends ChartWidget
{
    protected static ?string $heading = 'Permintaan Pinjam (7 Hari Terakhir)';
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        // Mengambil data aktivitas real-time dari tabel asset_requests
        $data = collect(range(6, 0))->map(function ($days) {
            $date = Carbon::now()->subDays($days);
            
            return [
                'label' => $date->translatedFormat('D'), 
                'count' => AssetRequest::whereDate('created_at', $date)->count(),
            ];
        });

        return [
    'datasets' => [
        [
            'label' => 'Permintaan Pinjam',
            'data' => $data->pluck('count')->toArray(),
            'fill' => 'start',
            'borderColor' => '#E21C11', // Merah
            'backgroundColor' => 'rgba(226, 28, 17, 0.1)', // Glow Merah
            'tension' => 0.4,
        ],
    ],
    'labels' => $data->pluck('label')->toArray(),
];
    }

    protected function getType(): string
    {
        return 'line';
    }
}