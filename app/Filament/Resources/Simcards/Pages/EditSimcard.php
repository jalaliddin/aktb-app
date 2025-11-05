<?php

namespace App\Filament\Resources\Simcards\Pages;

use App\Filament\Resources\Simcards\SimcardResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSimcard extends EditRecord
{
    protected static string $resource = SimcardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
