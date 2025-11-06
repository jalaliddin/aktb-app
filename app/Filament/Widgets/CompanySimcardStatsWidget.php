<?php
// app/Filament/Widgets/CompanySimcardStatsWidget.php

namespace App\Filament\Widgets;

use App\Models\Company;
use App\Models\Simcard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class CompanySimcardStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        // SQL query orqali tashkilotlar bo'yicha SIM cardlar statistikasi
        $companyStats = DB::table('companies')
            ->leftJoin('departments', 'companies.id', '=', 'departments.company_id')
            ->leftJoin('positions', 'departments.id', '=', 'positions.department_id') 
            ->leftJoin('employees', 'positions.id', '=', 'employees.position_id')
            ->leftJoin('simcards', 'employees.id', '=', 'simcards.employee_id')
            ->select(
                'companies.id',
                'companies.name',
                DB::raw('COUNT(simcards.id) as total_simcards'),
                DB::raw('SUM(CASE WHEN simcards.status = 1 THEN 1 ELSE 0 END) as active_simcards')
            )
            ->groupBy('companies.id', 'companies.name')
            ->having('total_simcards', '>', 0)
            ->orderBy('total_simcards', 'desc')
            ->limit(6)
            ->get();

        $stats = [];

        foreach ($companyStats as $company) {
            $total = $company->total_simcards;
            $active = $company->active_simcards;
            $inactive = $total - $active;
            
            $activePercentage = $total > 0 ? round(($active / $total) * 100, 1) : 0;

            $stats[] = Stat::make($company->name, $total)
                ->description("{$active} ta faol ({$activePercentage}%)")
                ->descriptionIcon($this->getCompanyIcon($company->name))
                ->color($this->getCompanyColor($company->id))
                // ->url(route('filament.admin.resources.companies.view', ['record' => $company->id]))
                ->extraAttributes([
                    'class' => 'cursor-pointer hover:shadow-lg transition-shadow',
                ]);
        }

        // Agar tashkilotlar bo'lmasa, umumiy statistikani ko'rsatish
        if (empty($stats)) {
            $totalSimcards = Simcard::count();
            $activeSimcards = Simcard::where('status', true)->count();
            $inactiveSimcards = Simcard::where('status', false)->count();

            $stats[] = Stat::make('Jami SIM Kartalar', $totalSimcards)
                ->description('Barcha tashkilotlar')
                ->descriptionIcon('heroicon-o-building-office')
                ->color('primary');
        }

        return $stats;
    }

    /**
     * Tashkilot nomiga qarab icon tanlash
     */
    private function getCompanyIcon(string $companyName): string
    {
        $icons = [
            'heroicon-o-building-office',
            'heroicon-o-building-storefront', 
            'heroicon-o-building-library',
            'heroicon-o-building-bank',
            'heroicon-o-hospital',
            'heroicon-o-academic-cap',
            'heroicon-o-computer-desktop',
            'heroicon-o-truck',
            'heroicon-o-shopping-bag',
        ];

        $hash = crc32($companyName);
        return $icons[$hash % count($icons)];
    }

    /**
     * Tashkilot ID si bo'yicha rang tanlash
     */
    private function getCompanyColor(int $companyId): string
    {
        $colors = ['primary', 'success', 'warning', 'danger', 'info', 'gray'];
        return $colors[$companyId % count($colors)];
    }

    protected function getColumns(): int
    {
        return 3;
    }
}