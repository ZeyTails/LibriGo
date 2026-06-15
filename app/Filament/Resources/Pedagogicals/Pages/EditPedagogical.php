<?php

namespace App\Filament\Resources\Pedagogicals\Pages;

use App\Filament\Resources\Pedagogicals\PedagogicalResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPedagogical extends EditRecord
{
    protected static string $resource = PedagogicalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
