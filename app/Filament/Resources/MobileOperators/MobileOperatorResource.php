<?php

namespace App\Filament\Resources\MobileOperators;

use App\Filament\Resources\MobileOperators\Pages\CreateMobileOperator;
use App\Filament\Resources\MobileOperators\Pages\EditMobileOperator;
use App\Filament\Resources\MobileOperators\Pages\ListMobileOperators;
use App\Filament\Resources\MobileOperators\Schemas\MobileOperatorForm;
use App\Filament\Resources\MobileOperators\Tables\MobileOperatorsTable;
use App\Models\MobileOperator;
use BackedEnum;
use Carbon\Unit;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MobileOperatorResource extends Resource
{
    protected static string | UnitEnum | null $navigationGroup = 'Sim Kartalar Boshqaruvi';
    protected static ?string $navigationLabel = 'Hamkor Operatorlar';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Link;
    protected static ?int $navigationSort = 5;
    protected static ?string $model = MobileOperator::class;

    // protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Mobile Operator';

    public static function form(Schema $schema): Schema
    {
        return MobileOperatorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MobileOperatorsTable::configure($table);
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
            'index' => ListMobileOperators::route('/'),
            'create' => CreateMobileOperator::route('/create'),
            'edit' => EditMobileOperator::route('/{record}/edit'),
        ];
    }
}
