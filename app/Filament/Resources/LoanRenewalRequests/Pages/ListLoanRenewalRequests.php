<?php

namespace App\Filament\Resources\LoanRenewalRequests\Pages;

use App\Filament\Resources\LoanRenewalRequests\LoanRenewalRequestResource;
use Filament\Resources\Pages\ListRecords;

class ListLoanRenewalRequests extends ListRecords
{
    protected static string $resource = LoanRenewalRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
