<?php

namespace App\Filament\Resources\Payrolls\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class PayrollsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('receipt_number')
                    ->searchable()
                    ->sortable()
                    ->label('رقم الايصال'),
                \Filament\Tables\Columns\TextColumn::make('employee.full_name')
                    ->searchable()
                    ->sortable()
                    ->label('الموظف'),
                \Filament\Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable()
                    ->label('التاريخ'),
                \Filament\Tables\Columns\TextColumn::make('amount')
                    ->money('lyd')
                    ->sortable()
                    ->label('الصافي'),
                \Filament\Tables\Columns\TextColumn::make('month')
                    ->label('الشهر'),
                \Filament\Tables\Columns\TextColumn::make('year')
                    ->label('السنة'),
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
