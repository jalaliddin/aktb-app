<?php

namespace App\Filament\Resources\MobileContracts\Pages;

use App\Filament\Resources\MobileContracts\MobileContractResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMobileContract extends EditRecord
{
    protected static string $resource = MobileContractResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
