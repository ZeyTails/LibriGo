<?php

namespace App\Filament\Resources\BookAvailabilityAlerts\Pages;

use App\Filament\Resources\BookAvailabilityAlerts\BookAvailabilityAlertResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBookAvailabilityAlert extends ViewRecord
{
    protected static string $resource = BookAvailabilityAlertResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
