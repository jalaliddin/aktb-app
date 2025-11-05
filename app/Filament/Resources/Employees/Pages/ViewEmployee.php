<?php
// app/Filament/Resources/EmployeeResource/Pages/ViewEmployee.php

namespace App\Filament\Resources\Employees\Pages;

use App\Filament\Resources\Employees\EmployeeResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewEmployee extends ViewRecord
{
    protected static string $resource = EmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    // Infolist ni o'chirib tashlash yoki soddalashtirish
    // public function infolist(Infolist $infolist): Infolist
    // {
    //     return $infolist->schema([]);
    // }
}