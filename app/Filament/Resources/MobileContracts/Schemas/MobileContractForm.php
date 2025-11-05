<?php

namespace App\Filament\Resources\MobileContracts\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MobileContractForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                DatePicker::make('contract_date')
                    ->required(),
                TextInput::make('contract_number')
                    ->required(),
            ]);
    }
}
