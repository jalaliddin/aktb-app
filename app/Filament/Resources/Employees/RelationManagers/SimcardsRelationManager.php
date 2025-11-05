<?php
// app/Filament/Resources/EmployeeResource/RelationManagers/SimcardsRelationManager.php

namespace App\Filament\Resources\EmployeeResource\RelationManagers;

use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;

class SimcardsRelationManager extends RelationManager
{
    protected static string $relationship = 'simcards';

    protected static ?string $title = 'SIM Kartalar';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('number')
                    ->label('Number')
                    ->searchable()
                    ->formatStateUsing(fn ($state) => '+998 ' . $state)
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('sim_number')
                    ->label('Sim number')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\IconColumn::make('status')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('employee.name')
                    ->label('Employee')
                    ->sortable()
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('purpose.name')
                    ->label('Purpose')
                    ->sortable()
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('tariff.name')
                    ->label('Tariff')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                ViewAction::make(),
            ])
            ->bulkActions([
                //
            ])
            ->emptyStateDescription('Xodimga biriktirilgan SIM karta yo\'q');
    }

    // Form ni butunlay o'chirish
    // public function form(Forms\Form $form): Forms\Form
    // {
    //     return $form->schema([]);
    // }
}