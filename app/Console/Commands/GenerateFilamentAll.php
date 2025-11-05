<?php
// app/Console/Commands/GenerateFilamentAll.php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateFilamentAll extends Command
{
    protected $signature = 'generate:filament-all';
    protected $description = 'Generate all Filament components';

    public function handle()
    {
        // Pages
        $this->call('make:filament-page', ['name' => 'Dashboard']);
        $this->call('make:filament-page', ['name' => 'Reports']);
        
        // Widgets
        $this->call('make:filament-widget', ['name' => 'StatsOverview']);
        $this->call('make:filament-widget', ['name' => 'EmployeeStats']);
        
        // Relation Managers
        $this->call('make:filament-relation-manager', [
            'resource' => 'CompanyResource', 
            'relationship' => 'departments'
        ]);
        
        $this->call('make:filament-relation-manager', [
            'resource' => 'EmployeeResource',
            'relationship' => 'simcards' 
        ]);

        $this->info('🎉 All Filament components generated!');
    }
}