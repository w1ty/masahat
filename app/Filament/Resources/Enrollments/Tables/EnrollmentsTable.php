<?php

namespace App\Filament\Resources\Enrollments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class EnrollmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('enrollment_number')
                    ->searchable()
                    ->sortable()
                    ->label('رقم التسجيل'),
                \Filament\Tables\Columns\TextColumn::make('student.full_name')
                    ->searchable()
                    ->sortable()
                    ->label('الطالب'),
                \Filament\Tables\Columns\TextColumn::make('course.name')
                    ->searchable()
                    ->sortable()
                    ->label('الكورس'),
                \Filament\Tables\Columns\IconColumn::make('added_to_group')
                    ->boolean()
                    ->label('في القروب'),
                \Filament\Tables\Columns\TextColumn::make('amount_remaining')
                    ->money('lyd')
                    ->sortable()
                    ->label('المتبقي'),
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
