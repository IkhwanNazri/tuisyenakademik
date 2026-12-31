<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TransactionStats extends BaseWidget
{
    protected function getStats(): array
    {
        $totalEarnings = Transaction::where('status', '1')->sum('jumlah');
        $successCount = Transaction::where('status', '1')->count();
        $pendingCount = Transaction::where('status', '2')->count();

        return [
            Stat::make('Jumlah Kutipan (Berjaya)', 'RM ' . number_format($totalEarnings, 2))
                ->description('Total pendapatan dari yuran')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Transaksi Berjaya', $successCount)
                ->description('Bilangan bayaran selesai')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Transaksi Pending', $pendingCount)
                ->description('Bayaran yang belum selesai')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
