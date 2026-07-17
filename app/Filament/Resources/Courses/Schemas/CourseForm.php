<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('course_number')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->label('رقم الكورس'),
                \Filament\Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('اسم الكورس'),
                \Filament\Forms\Components\Select::make('trainer_id')
                    ->relationship('trainer', 'full_name')
                    ->required()
                    ->label('المدرب'),
                \Filament\Forms\Components\TextInput::make('duration_days')
                    ->numeric()
                    ->required()
                    ->label('مدة الكورس (أيام)'),
                \Filament\Forms\Components\TextInput::make('schedule_type')
                    ->required()
                    ->label('نوع الجدول'),
                \Filament\Forms\Components\TextInput::make('total_hours')
                    ->numeric()
                    ->required()
                    ->label('عدد الساعات'),
                \Filament\Forms\Components\TextInput::make('timing')
                    ->required()
                    ->label('التوقيت'),
                \Filament\Forms\Components\TextInput::make('student_price')
                    ->numeric()
                    ->required()
                    ->label('سعر الطالب'),
                \Filament\Forms\Components\TextInput::make('max_students')
                    ->numeric()
                    ->required()
                    ->label('الحد الأقصى'),
                \Filament\Forms\Components\Select::make('status')
                    ->options([
                        'Active' => 'نشط',
                        'Completed' => 'مكتمل',
                        'Cancelled' => 'ملغي',
                    ])
                    ->required()
                    ->label('الحالة'),
                \Filament\Forms\Components\DatePicker::make('start_date')
                    ->required()
                    ->label('تاريخ البداية'),
                \Filament\Forms\Components\DatePicker::make('end_date')
                    ->required()
                    ->label('تاريخ الانتهاء'),
                \Filament\Forms\Components\FileUpload::make('image')
                    ->image()
                    ->label('صورة الغلاف (Cover Image)'),
                \Filament\Forms\Components\RichEditor::make('description')
                    ->columnSpanFull()
                    ->label('الوصف التفصيلي (Syllabus)'),
            ]);
    }
}
