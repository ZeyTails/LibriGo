<?php

namespace App\Filament\Resources\LoanRenewalRequests\Pages;

use App\Filament\Resources\LoanRenewalRequests\LoanRenewalRequestResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewLoanRenewalRequest extends ViewRecord
{
    protected static string $resource = LoanRenewalRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
