<?php

namespace App\Filament\Widgets;

use App\Models\Report;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Laporan', Report::count())
                ->description('Semua laporan yang masuk')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Laporan Pending', Report::where('status', 'Pending')->count())
                ->description('Laporan yang butuh verifikasi')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('warning'),
            Stat::make('Total Pengguna Aktif', User::where('role', '!=', 'Admin')->count())
                ->description('Jumlah Mahasiswa & Dosen')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('info'),
        ];
    }
}