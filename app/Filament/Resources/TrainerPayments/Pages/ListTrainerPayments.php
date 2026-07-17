<?php

namespace App\Filament\Resources\TrainerPayments\Pages;

use App\Filament\Resources\TrainerPayments\TrainerPaymentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrainerPayments extends ListRecords
{
    protected static string $resource = TrainerPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
