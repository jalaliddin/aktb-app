<?php

namespace App\Filament\Resources\SimcardTariffServices;

use App\Filament\Resources\SimcardTariffServices\Pages\CreateSimcardTariffService;
use App\Filament\Resources\SimcardTariffServices\Pages\EditSimcardTariffService;
use App\Filament\Resources\SimcardTariffServices\Pages\ListSimcardTariffServices;
use App\Filament\Resources\SimcardTariffServices\Schemas\SimcardTariffServiceForm;
use App\Filament\Resources\SimcardTariffServices\Tables\SimcardTariffServicesTable;
use App\Models\SimcardTariffService;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SimcardTariffServiceResource extends Resource
{
    protected static string | UnitEnum | null $navigationGroup = 'Sim Kartalar Boshqaruvi';
    protected static ?string $navigationLabel = 'Sim Karta Xizmatlari';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::PencilSquare;
    protected static ?int $navigationSort = 10;
    protected static ?string $model = SimcardTariffService::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Sim karta tarif xizmati';

    public static function form(Schema $schema): Schema
    {
        return SimcardTariffServiceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SimcardTariffServicesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSimcardTariffServices::route('/'),
            'create' => CreateSimcardTariffService::route('/create'),
            'edit' => EditSimcardTariffService::route('/{record}/edit'),
        ];
    }
}
