<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Models\Department;
use App\Models\Position;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Collection;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('position_id')
                    ->label('Lavozim')
                    ->options(function (): Collection {
                        return Department::with(['positions' => function ($query) {
                            $query->orderBy('name');
                        }])
                            ->has('positions')
                            ->orderBy('name')
                            ->get()
                            ->mapWithKeys(function (Department $department) {
                                $positions = $department->positions->mapWithKeys(function (Position $position) {
                                    return [$position->id => "{$position->name}"];
                                })->toArray();

                                return [$department->name => $positions];
                            });
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $position = Position::with('department')->find($state);
                            if ($position && $position->department) {
                                $set('department_id', $position->department->id);
                            }
                        }
                    })
                    ->getSearchResultsUsing(function (string $search): array {
                        // Position nomi yoki department nomi bo'yicha qidirish
                        $positions = Position::with('department')
                            ->where(function ($query) use ($search) {
                                $query->where('name', 'like', "%{$search}%")
                                    ->orWhereHas('department', function ($query) use ($search) {
                                        $query->where('name', 'like', "%{$search}%");
                                    });
                            })
                            ->orderBy('name')
                            ->limit(50)
                            ->get();

                        $groupedPositions = [];

                        foreach ($positions as $position) {
                            $departmentName = $position->department ? $position->department->name : 'Noma\'lum Bo\'lim';
                            $groupedPositions[$departmentName][$position->id] = $position->name;
                        }

                        return $groupedPositions;
                    })
                    ->getOptionLabelFromRecordUsing(
                        fn(Position $record) =>
                        $record->department ?
                            "{$record->department->name} - {$record->name}" :
                            $record->name
                    ),

                Select::make('department_id')
                    ->label('Bo\'lim')
                    ->relationship('position.department', 'name')
                    ->disabled()
                    ->dehydrated(false)
                    ->default(null),
            ]);
    }
}
