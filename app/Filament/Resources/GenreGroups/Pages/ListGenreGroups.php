<?php

namespace App\Filament\Resources\GenreGroups\Pages;

use App\Filament\Resources\GenreGroups\GenreGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGenreGroups extends ListRecords
{
    protected static string $resource = GenreGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
