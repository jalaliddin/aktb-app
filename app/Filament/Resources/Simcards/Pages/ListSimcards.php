<?php

namespace App\Filament\Resources\Simcards\Pages;

use App\Filament\Resources\Simcards\SimcardResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSimcards extends ListRecords
{
    protected static string $resource = SimcardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
