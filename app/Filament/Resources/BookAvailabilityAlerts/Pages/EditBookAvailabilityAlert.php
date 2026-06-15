<?php

namespace App\Filament\Resources\BookAvailabilityAlerts\Pages;

use App\Filament\Resources\BookAvailabilityAlerts\BookAvailabilityAlertResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBookAvailabilityAlert extends EditRecord
{
    protected static string $resource = BookAvailabilityAlertResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
