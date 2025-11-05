<?php

namespace App\Filament\Resources\SimcardTariffServices\Pages;

use App\Filament\Resources\SimcardTariffServices\SimcardTariffServiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSimcardTariffService extends EditRecord
{
    protected static string $resource = SimcardTariffServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
