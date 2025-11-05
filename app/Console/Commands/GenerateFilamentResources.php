<?php
// app/Console/Commands/GenerateFilamentResources.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class GenerateFilamentResources extends Command
{
    protected $signature = 'generate:filament-resources';
    protected $description = 'Generate Filament resources for all models';

    protected $models = [
        'Company',
        'Department', 
        'Position',
        'Employee',
        'MobileContract',
        'MobileOperator',
        'Purpose',
        'Simcard',
        'SimcardTariffService',
        'Tariff',
        'TariffService',
    ];

    public function handle()
    {
        foreach ($this->models as $model) {
            $this->info("Generating Filament resource for {$model}...");
            
            try {
                // Filament 3.x da yangi syntax
                Artisan::call('make:filament-resource', [
                    'name' => $model,
                    '--generate' => true,
                ]);

                $this->info("✅ {$model} resource generated successfully!");
            } catch (\Exception $e) {
                $this->error("❌ Failed to generate {$model}: " . $e->getMessage());
            }
        }

        $this->info('🎉 All Filament resources generated successfully!');
    }
}