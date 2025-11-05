<?php

namespace App\Filament\Resources\SimcardTariffServices\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SimcardTariffServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('simcard_id')
                    ->relationship('simcard', 'number')
                    ->required(),
                Select::make('tariff_service_id')
                    ->relationship('tariffService', 'name')
                    ->required(),
            ]);
    }
}
