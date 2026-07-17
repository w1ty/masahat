<?php

namespace App\Filament\Resources\TrainerPayments;

use App\Filament\Resources\TrainerPayments\Pages\CreateTrainerPayment;
use App\Filament\Resources\TrainerPayments\Pages\EditTrainerPayment;
use App\Filament\Resources\TrainerPayments\Pages\ListTrainerPayments;
use App\Filament\Resources\TrainerPayments\Schemas\TrainerPaymentForm;
use App\Filament\Resources\TrainerPayments\Tables\TrainerPaymentsTable;
use App\Models\TrainerPayment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TrainerPaymentResource extends Resource
{
    protected static ?string $model = TrainerPayment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return TrainerPaymentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TrainerPaymentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTrainerPayments::route('/'),
            'create' => CreateTrainerPayment::route('/create'),
            'edit' => EditTrainerPayment::route('/{record}/edit'),
        ];
    }
}
