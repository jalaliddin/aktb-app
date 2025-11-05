<?php

namespace App\Filament\Resources\Simcards;

use App\Filament\Resources\Simcards\Pages\CreateSimcard;
use App\Filament\Resources\Simcards\Pages\EditSimcard;
use App\Filament\Resources\Simcards\Pages\ListSimcards;
use App\Filament\Resources\Simcards\Schemas\SimcardForm;
use App\Filament\Resources\Simcards\Tables\SimcardsTable;
use App\Models\Simcard;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SimcardResource extends Resource
{
    protected static string | UnitEnum | null $navigationGroup = 'Sim Kartalar Boshqaruvi';
    protected static ?string $navigationLabel = 'Sim Kartalar';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Phone;
    protected static ?int $navigationSort = 9;
    protected static ?string $model = Simcard::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Sim karta';

    public static function form(Schema $schema): Schema
    {
        return SimcardForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SimcardsTable::configure($table);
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
            'index' => ListSimcards::route('/'),
            'create' => CreateSimcard::route('/create'),
            'edit' => EditSimcard::route('/{record}/edit'),
        ];
    }
}
