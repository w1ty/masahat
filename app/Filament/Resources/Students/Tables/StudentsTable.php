<?php

namespace App\Filament\Resources\Students\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('student_number')
                    ->searchable()
                    ->sortable()
                    ->label('رقم الطالب'),
                \Filament\Tables\Columns\TextColumn::make('full_name')
                    ->searchable()
                    ->sortable()
                    ->label('الاسم الرباعي'),
                \Filament\Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->label('الهاتف'),
                \Filament\Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->label('الايميل'),
                \Filament\Tables\Columns\TextColumn::make('gender')
                    ->label('الجنس'),
                \Filament\Tables\Columns\TextColumn::make('identity_status')
                    ->label('الهوية'),
                \Filament\Tables\Columns\TextColumn::make('registration_date')
                    ->date()
                    ->sortable()
                    ->label('تاريخ التسجيل'),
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
