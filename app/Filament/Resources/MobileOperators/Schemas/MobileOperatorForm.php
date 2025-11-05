<?php

namespace App\Filament\Resources\MobileOperators\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MobileOperatorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('employee_name')
                    ->required(),
                TextInput::make('contact_number')
                    ->required(),
                Textarea::make('address')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('logo'),
                Select::make('mobile_contract_id')
                    ->relationship('mobileContract', 'name')
                    ->required(),
            ]);
    }
}
