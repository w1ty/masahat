<?php

namespace App\Filament\Resources\TrainerPayments\Schemas;

use Filament\Schemas\Schema;

class TrainerPaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('receipt_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->label('رقم الايصال'),
                \Filament\Forms\Components\Select::make('trainer_id')
                    ->relationship('trainer', 'full_name')
                    ->searchable()
                    ->required()
                    ->label('المدرب'),
                \Filament\Forms\Components\Select::make('course_id')
                    ->relationship('course', 'name')
                    ->searchable()
                    ->required()
                    ->label('الكورس'),
                \Filament\Forms\Components\DatePicker::make('date')
                    ->required()
                    ->default(now())
                    ->label('التاريخ'),
                \Filament\Forms\Components\TextInput::make('amount')
                    ->numeric()
                    ->required()
                    ->label('المبلغ'),
                \Filament\Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات')
                    ->columnSpanFull(),
            ]);
    }
}
