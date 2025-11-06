<?php
// app/Filament/Resources/PositionResource/Pages/ViewPosition.php

namespace App\Filament\Resources\PositionResource\Pages;

use App\Filament\Resources\Positions\PositionResource;

use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewPosition extends ViewRecord
{
    protected static string $resource = PositionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    // Infolist ni o'chirib tashlash - faqat asosiy ma'lumotlar ko'rinadi
    // public function infolist(Infolist $infolist): Infolist
    // {
    //     return $infolist->schema([]);
    // }
}