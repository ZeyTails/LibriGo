<?php

namespace App\Filament\Resources\Pedagogicals\Pages;

use App\Filament\Resources\Pedagogicals\PedagogicalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPedagogicals extends ListRecords
{
    protected static string $resource = PedagogicalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
