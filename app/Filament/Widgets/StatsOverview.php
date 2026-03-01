<?php

namespace App\Filament\Widgets;

use App\Models\Accommodation;
use App\Models\Attraction;
use App\Models\Article;
use App\Models\Business;
use App\Models\Event;
use App\Models\Institution;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        return [
            Stat::make('Attractions', Attraction::where('status', 'published')->count())
                ->description('Published attractions')
                ->descriptionIcon('heroicon-m-map-pin')
                ->color('success'),

            Stat::make('Businesses', Business::where('status', 'published')->count())
                ->description('Listed businesses')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color('primary'),

            Stat::make('Accommodations', Accommodation::where('status', 'published')->count())
                ->description('Places to stay')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('info'),

            Stat::make('Events', Event::where('status', 'published')->count())
                ->description('Upcoming events')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('warning'),

            Stat::make('Articles', Article::where('status', 'published')->count())
                ->description('Published articles')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('success'),

            Stat::make('Institutions', Institution::where('status', 'published')->count())
                ->description('Schools & facilities')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('gray'),
        ];
    }
}
