<?php

namespace App\Filament\Resources\Simcards\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SimcardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('number')
                    ->required(),
                TextInput::make('sim_number')
                    ->required(),
                Toggle::make('status')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                Select::make('employee_id')
                    ->relationship('employee', 'name')
                    ->required(),
                Select::make('purpose_id')
                    ->relationship('purpose', 'name')
                    ->required(),
                Select::make('tariff_id')
                    ->relationship('tariff', 'name')
                    ->required(),
            ]);
    }
}
