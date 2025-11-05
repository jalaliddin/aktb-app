<?php

namespace App\Filament\Resources\Tariffs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TariffForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('minutes')
                    ->required(),
                TextInput::make('internet_limit')
                    ->required(),
                TextInput::make('sms')
                    ->required()
                    ->numeric(),
                Select::make('contract_id')
                    ->relationship('mobileContract', 'name')
                    ->required(),
            ]);
    }
}
