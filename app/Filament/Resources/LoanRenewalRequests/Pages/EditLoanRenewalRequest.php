<?php

namespace App\Filament\Resources\LoanRenewalRequests\Pages;

use App\Filament\Resources\LoanRenewalRequests\LoanRenewalRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditLoanRenewalRequest extends EditRecord
{
    protected static string $resource = LoanRenewalRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
