<?php

namespace App\Filament\Resources\TrainerPayments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class TrainerPaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('receipt_number')
                    ->searchable()
                    ->sortable()
                    ->label('رقم الايصال'),
                \Filament\Tables\Columns\TextColumn::make('trainer.full_name')
                    ->searchable()
                    ->sortable()
                    ->label('المدرب'),
                \Filament\Tables\Columns\TextColumn::make('course.name')
                    ->searchable()
                    ->sortable()
                    ->label('الكورس'),
                \Filament\Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable()
                    ->label('التاريخ'),
                \Filament\Tables\Columns\TextColumn::make('amount')
                    ->money('lyd')
                    ->sortable()
                    ->label('المبلغ'),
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
