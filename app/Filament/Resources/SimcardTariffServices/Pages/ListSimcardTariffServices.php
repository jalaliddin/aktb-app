<?php

namespace App\Filament\Resources\SimcardTariffServices\Pages;

use App\Filament\Resources\SimcardTariffServices\SimcardTariffServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSimcardTariffServices extends ListRecords
{
    protected static string $resource = SimcardTariffServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
