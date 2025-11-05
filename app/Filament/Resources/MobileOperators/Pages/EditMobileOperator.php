<?php

namespace App\Filament\Resources\MobileOperators\Pages;

use App\Filament\Resources\MobileOperators\MobileOperatorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMobileOperator extends EditRecord
{
    protected static string $resource = MobileOperatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
