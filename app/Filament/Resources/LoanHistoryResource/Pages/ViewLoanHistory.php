<?php

namespace App\Filament\Resources\LoanHistoryResource\Pages;

use App\Filament\Resources\LoanHistoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLoanHistory extends ViewRecord
{
    protected static string $resource = LoanHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
