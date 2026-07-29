<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('employee_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->label('الرقم الوظيفي'),
                \Filament\Forms\Components\Select::make('employee_type')
                    ->options([
                        'موظف' => 'موظف',
                        'مدرب' => 'مدرب',
                    ])
                    ->required()
                    ->label('نوع الموظف'),
                \Filament\Forms\Components\DatePicker::make('hire_date')
                    ->required()
                    ->label('تاريخ المباشرة'),
                \Filament\Forms\Components\TextInput::make('full_name')
                    ->required()
                    ->maxLength(255)
                    ->label('الاسم الرباعي'),
                \Filament\Forms\Components\TextInput::make('job_title')
                    ->required()
                    ->maxLength(255)
                    ->label('المسمى الوظيفي'),
                \Filament\Forms\Components\TextInput::make('department')
                    ->required()
                    ->maxLength(255)
                    ->label('الإدارة/القسم'),
                \Filament\Forms\Components\TextInput::make('national_id')
                    ->required()
                    ->maxLength(255)
                    ->label('رقم الهوية'),
                \Filament\Forms\Components\TextInput::make('phone')
                    ->required()
                    ->maxLength(255)
                    ->label('الهاتف'),
                \Filament\Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->label('البريد الإلكتروني'),
                \Filament\Forms\Components\TextInput::make('base_salary')
                    ->numeric()
                    ->label('الراتب الأساسي'),
                \Filament\Forms\Components\TextInput::make('trainer_percentage')
                    ->numeric()
                    ->label('نسبة المدرب (%)'),
                \Filament\Forms\Components\TextInput::make('bank_name')
                    ->maxLength(255)
                    ->label('المصرف'),
                \Filament\Forms\Components\TextInput::make('bank_account')
                    ->maxLength(255)
                    ->label('رقم الحساب'),
                \Filament\Forms\Components\TextInput::make('password')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create')
                    ->label('كلمة المرور (للدخول كمدرب)'),
            ]);
    }
}
