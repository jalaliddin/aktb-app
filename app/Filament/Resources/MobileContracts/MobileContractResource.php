<?php

namespace App\Filament\Resources\MobileContracts;

use App\Filament\Resources\MobileContracts\Pages\CreateMobileContract;
use App\Filament\Resources\MobileContracts\Pages\EditMobileContract;
use App\Filament\Resources\MobileContracts\Pages\ListMobileContracts;
use App\Filament\Resources\MobileContracts\Schemas\MobileContractForm;
use App\Filament\Resources\MobileContracts\Tables\MobileContractsTable;
use App\Models\MobileContract;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MobileContractResource extends Resource
{
    protected static string | UnitEnum | null $navigationGroup = 'Sim Kartalar Boshqaruvi';
    protected static ?string $navigationLabel = 'Shartnomalar';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentPlus;
    protected static ?int $navigationSort = 4;
    protected static ?string $model = MobileContract::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Mobil Operator Shartnoma';

    public static function form(Schema $schema): Schema
    {
        return MobileContractForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MobileContractsTable::configure($table);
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
            'index' => ListMobileContracts::route('/'),
            'create' => CreateMobileContract::route('/create'),
            'edit' => EditMobileContract::route('/{record}/edit'),
        ];
    }
}
