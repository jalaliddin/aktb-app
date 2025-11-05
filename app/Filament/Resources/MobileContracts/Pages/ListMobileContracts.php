<?php

namespace App\Filament\Resources\MobileContracts\Pages;

use App\Filament\Resources\MobileContracts\MobileContractResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMobileContracts extends ListRecords
{
    protected static string $resource = MobileContractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
