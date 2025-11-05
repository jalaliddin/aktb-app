<?php

namespace App\Filament\Widgets;

use App\Models\Simcard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SimcardStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Active SIM Cards', Simcard::where('status', true)->count())
                ->description('Faol simkartalar')
                ->descriptionColor('success')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('Inactive SIM Cards', Simcard::where('status', false)->count())
                ->description('Faol emas simkartalar')
                ->descriptionColor('danger')
                ->color('danger')
                ->icon('heroicon-o-x-circle'),

            Stat::make('Total SIM Cards', Simcard::count())
                ->description('Jami simkartalar')
                ->descriptionColor('primary')
                ->icon('heroicon-o-squares-2x2'),
        ];
    }
}
