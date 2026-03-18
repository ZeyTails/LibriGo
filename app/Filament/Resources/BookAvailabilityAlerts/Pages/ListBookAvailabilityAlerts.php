<?php

namespace App\Filament\Resources\BookAvailabilityAlerts\Pages;

use App\Filament\Resources\BookAvailabilityAlerts\BookAvailabilityAlertResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBookAvailabilityAlerts extends ListRecords
{
    protected static string $resource = BookAvailabilityAlertResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
