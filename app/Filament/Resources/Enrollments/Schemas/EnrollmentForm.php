<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use Filament\Schemas\Schema;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('enrollment_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->label('رقم التسجيل'),
                \Filament\Forms\Components\Select::make('student_id')
                    ->relationship('student', 'full_name')
                    ->searchable()
                    ->required()
                    ->label('الطالب'),
                \Filament\Forms\Components\Select::make('course_id')
                    ->relationship('course', 'name')
                    ->searchable()
                    ->required()
                    ->label('الكورس'),
                \Filament\Forms\Components\TextInput::make('telegram_link')
                    ->url()
                    ->label('ربط قروب التلقرام'),
                \Filament\Forms\Components\Toggle::make('added_to_group')
                    ->label('هل تم اضافته للقروب (نعم/لا)'),
                \Filament\Forms\Components\TextInput::make('course_price')
                    ->numeric()
                    ->required()
                    ->label('سعر الكورس'),
                \Filament\Forms\Components\TextInput::make('amount_paid')
                    ->numeric()
                    ->required()
                    ->default(0)
                    ->label('المدفوع'),
                \Filament\Forms\Components\TextInput::make('amount_remaining')
                    ->numeric()
                    ->required()
                    ->label('المتبقي'),
            ]);
    }
}
