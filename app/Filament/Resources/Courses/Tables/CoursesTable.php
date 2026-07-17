<?php

namespace App\Filament\Resources\Courses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class CoursesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('image')
                    ->label('صورة'),
                \Filament\Tables\Columns\TextColumn::make('course_number')
                    ->searchable()
                    ->sortable()
                    ->label('رقم الكورس'),
                \Filament\Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('اسم الكورس'),
                \Filament\Tables\Columns\TextColumn::make('trainer.full_name')
                    ->searchable()
                    ->sortable()
                    ->label('المدرب'),
                \Filament\Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->label('الحالة'),
                \Filament\Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable()
                    ->label('البداية'),
                \Filament\Tables\Columns\TextColumn::make('student_price')
                    ->money('lyd')
                    ->sortable()
                    ->label('السعر'),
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
