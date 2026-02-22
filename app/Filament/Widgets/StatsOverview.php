<?php

namespace App\Filament\Widgets;

use App\Models\Asset;
use App\Models\AssetRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    // Properti ini yang bikin dia rapi di urutan kedua setelah ucapan selamat datang
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        // Hitung data secara realtime untuk validasi dashboard
        $pendingCount = AssetRequest::where('status', 'pending')->count();
        $totalAset = Asset::count();
        $sedangDipinjam = AssetRequest::where('status', 'approved')->count();

        return [
            // Kotak 1: Total Aset
            Stat::make('Total Aset', $totalAset)
                ->description('Stok Terdata 📦')
                ->descriptionIcon('heroicon-m-cube')
                ->chart([10, 2, 10, 3, 15, 4, 17]) 
                ->color('info')
                ->url(route('filament.admin.resources.assets.index')),

            // Kotak 2: Pending Approval (Dinamis berdasarkan jumlah)
            Stat::make('Pending Approval', $pendingCount)
                ->description($pendingCount > 0 ? 'Butuh Tindakan Segera! 🔔' : 'Semua Beres! ✅')
                ->descriptionIcon($pendingCount > 0 ? 'heroicon-m-bell-alert' : 'heroicon-m-check-circle')
                ->chart([1, 5, 2, 8, 3, 10, 4]) 
                ->color($pendingCount > 0 ? 'danger' : 'success') 
                ->url(route('filament.admin.resources.asset-requests.index')),

            // Kotak 3: Sedang Dipinjam
            Stat::make('Sedang Dipinjam', $sedangDipinjam)
                ->description('Barang di Luar Gudang')
                ->descriptionIcon('heroicon-m-arrow-up-tray')
                ->chart([15, 4, 10, 2, 12, 4, 15])
                ->color('warning')
                ->url(route('filament.admin.resources.asset-requests.index')),
        ];
    }
}