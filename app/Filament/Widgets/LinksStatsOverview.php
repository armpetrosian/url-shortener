<?php

namespace App\Filament\Widgets;

use App\Models\Link;
use App\Models\LinkClick;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LinksStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $userId = auth()->id();

        return [
            Stat::make('Всего ссылок', Link::where('user_id', $userId)->count()),
            Stat::make(
                'Всего переходов',
                LinkClick::whereHas('link', fn ($query) => $query->where('user_id', $userId))->count(),
            ),
        ];
    }
}
