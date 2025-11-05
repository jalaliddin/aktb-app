<?php

namespace App\Filament\Resources\MobileOperators\Pages;

use App\Filament\Resources\MobileOperators\MobileOperatorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMobileOperators extends ListRecords
{
    protected static string $resource = MobileOperatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
