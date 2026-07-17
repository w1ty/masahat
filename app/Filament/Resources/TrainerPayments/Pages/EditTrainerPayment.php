<?php

namespace App\Filament\Resources\TrainerPayments\Pages;

use App\Filament\Resources\TrainerPayments\TrainerPaymentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTrainerPayment extends EditRecord
{
    protected static string $resource = TrainerPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
