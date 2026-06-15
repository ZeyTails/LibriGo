<?php

namespace App\Filament\Resources\Pedagogicals\Pages;

use App\Filament\Resources\Pedagogicals\PedagogicalResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPedagogical extends ViewRecord
{
    protected static string $resource = PedagogicalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
