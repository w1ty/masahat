<?php

namespace App\Filament\Resources\Employees\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class EmployeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('employee_number')
                    ->searchable()
                    ->sortable()
                    ->label('الرقم الوظيفي'),
                \Filament\Tables\Columns\TextColumn::make('full_name')
                    ->searchable()
                    ->sortable()
                    ->label('الاسم الرباعي'),
                \Filament\Tables\Columns\TextColumn::make('employee_type')
                    ->badge()
                    ->label('النوع'),
                \Filament\Tables\Columns\TextColumn::make('job_title')
                    ->searchable()
                    ->label('المسمى الوظيفي'),
                \Filament\Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->label('الهاتف'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
