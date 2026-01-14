<?php

namespace App\Filament\Widgets;

use App\Models\Income;
use Filament\Widgets\ChartWidget;

class MonthlyRevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Aylık Gelir Grafiği';
    
    protected static ?int $sort = 4;

    protected function getData(): array
    {
        // SQLite ve MySQL uyumlu sorgu
        $isSqlite = config('database.default') === 'sqlite';
        
        if ($isSqlite) {
            $revenues = Income::selectRaw('strftime("%m", date) as month, SUM(amount) as total')
                ->whereYear('date', now()->year)
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        } else {
            $revenues = Income::selectRaw('MONTH(date) as month, SUM(amount) as total')
                ->whereYear('date', now()->year)
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        }

        $months = [];
        $amounts = [];
        
        $monthNames = [
            1 => 'Ocak', 2 => 'Şubat', 3 => 'Mart', 4 => 'Nisan',
            5 => 'Mayıs', 6 => 'Haziran', 7 => 'Temmuz', 8 => 'Ağustos',
            9 => 'Eylül', 10 => 'Ekim', 11 => 'Kasım', 12 => 'Aralık'
        ];
        
        for ($i = 1; $i <= 12; $i++) {
            $months[] = $monthNames[$i];
            $monthKey = $isSqlite ? ($i < 10 ? '0' . $i : (string)$i) : $i;
            $revenue = $revenues->firstWhere('month', $monthKey);
            $amounts[] = $revenue ? (float)$revenue->total : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Gelir (₺)',
                    'data' => $amounts,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'callback' => "function(value) { return value + ' ₺'; }"
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
        ];
    }
}
