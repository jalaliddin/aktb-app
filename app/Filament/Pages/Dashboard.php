<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class Dashboard extends Page
{
    protected static ?string $navigationLabel = 'Dashboard';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Home;
    protected static ?int $navigationSort = 1;
    protected function getWidgets(): array
    {
        return [

            \App\Filament\Widgets\SimcardStats::class,
            // \App\Filament\Widgets\MobileOperatorStatsTempWidget::class,
            \App\Filament\Widgets\CompanySimcardStatsWidget::class,
        ];
    }

    // protected string $view = 'filament.pages.dashboard';
}
