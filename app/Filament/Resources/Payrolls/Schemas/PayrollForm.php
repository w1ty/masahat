<?php

namespace App\Filament\Resources\Payrolls\Schemas;

use Filament\Schemas\Schema;

class PayrollForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('receipt_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->label('رقم الايصال'),
                \Filament\Forms\Components\Select::make('employee_id')
                    ->relationship('employee', 'full_name')
                    ->searchable()
                    ->required()
                    ->label('الموظف'),
                \Filament\Forms\Components\DatePicker::make('date')
                    ->required()
                    ->default(now())
                    ->label('التاريخ'),
                \Filament\Forms\Components\TextInput::make('amount')
                    ->numeric()
                    ->required()
                    ->label('المبلغ'),
                \Filament\Forms\Components\Select::make('month')
                    ->options([
                        '1' => 'يناير', '2' => 'فبراير', '3' => 'مارس', '4' => 'أبريل',
                        '5' => 'مايو', '6' => 'يونيو', '7' => 'يوليو', '8' => 'أغسطس',
                        '9' => 'سبتمبر', '10' => 'أكتوبر', '11' => 'نوفمبر', '12' => 'ديسمبر',
                    ])
                    ->required()
                    ->label('الشهر'),
                \Filament\Forms\Components\TextInput::make('year')
                    ->numeric()
                    ->required()
                    ->default(date('Y'))
                    ->label('السنة'),
                \Filament\Forms\Components\TextInput::make('deductions')
                    ->numeric()
                    ->default(0)
                    ->label('الخصومات'),
                \Filament\Forms\Components\TextInput::make('bonuses')
                    ->numeric()
                    ->default(0)
                    ->label('المكافآت'),
                \Filament\Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات')
                    ->columnSpanFull(),
            ]);
    }
}
