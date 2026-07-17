<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('student_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default('STU-' . strtoupper(uniqid())),
                \Filament\Forms\Components\TextInput::make('full_name')
                    ->required()
                    ->maxLength(255)
                    ->label('الاسم الرباعي'),
                \Filament\Forms\Components\TextInput::make('phone')
                    ->required()
                    ->regex('/^(\+218|09)\d{8}$/')
                    ->label('الهاتف'),
                \Filament\Forms\Components\Select::make('gender')
                    ->options([
                        'ذكر' => 'ذكر',
                        'أنثى' => 'أنثى',
                    ])
                    ->required()
                    ->label('الجنس'),
                \Filament\Forms\Components\DatePicker::make('dob')
                    ->required()
                    ->label('تاريخ الميلاد'),
                \Filament\Forms\Components\TextInput::make('address')
                    ->required()
                    ->maxLength(255)
                    ->label('العنوان'),
                \Filament\Forms\Components\TextInput::make('email')
                    ->email()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->label('الايميل'),
                \Filament\Forms\Components\DatePicker::make('registration_date')
                    ->required()
                    ->default(now())
                    ->label('تاريخ التسجيل'),
                \Filament\Forms\Components\Select::make('identity_status')
                    ->options([
                        'Pending' => 'قيد الانتظار',
                        'Verified' => 'موثق',
                    ])
                    ->required()
                    ->label('الهوية'),
                \Filament\Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات')
                    ->columnSpanFull(),
                \Filament\Forms\Components\TextInput::make('password')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create')
                    ->label('كلمة المرور'),
            ]);
    }
}
