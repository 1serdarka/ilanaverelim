<?php

namespace App\Filament\Widgets;

use App\Models\Listing;
use App\Models\User;
use App\Models\Review;
use App\Models\Category;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    
    protected function getStats(): array
    {
        return [
            Stat::make('Toplam İlan', Listing::count())
                ->description('Aktif ve bekleyen ilanlar')
                ->descriptionIcon('heroicon-o-arrow-trending-up')
                ->color('success')
                ->chart([7, 12, 15, 18, 20, 22, 25]),
            
            Stat::make('Onaylı İlanlar', Listing::where('status', 1)->count())
                ->description('Yayında olan ilanlar')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
            
            Stat::make('Bekleyen İlanlar', Listing::where('status', 0)->count())
                ->description('Onay bekleyen ilanlar')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning'),
            
            Stat::make('Toplam Kullanıcı', User::count())
                ->description('Sistemdeki toplam kullanıcı sayısı')
                ->descriptionIcon('heroicon-o-users')
                ->color('info')
                ->chart([5, 8, 10, 12, 15, 18, 20]),
            
            Stat::make('Toplam Yorum', Review::count())
                ->description('Onaylı ve bekleyen yorumlar')
                ->descriptionIcon('heroicon-o-star')
                ->color('primary'),
            
            Stat::make('Onaylı Yorumlar', Review::where('is_approved', true)->count())
                ->description('Yayında olan yorumlar')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
            
            Stat::make('Toplam Kategori', Category::count())
                ->description('Sistemdeki kategori sayısı')
                ->descriptionIcon('heroicon-o-tag')
                ->color('gray'),
        ];
    }
}
