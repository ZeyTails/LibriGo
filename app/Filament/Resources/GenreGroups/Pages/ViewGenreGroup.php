<?php

namespace App\Filament\Resources\GenreGroups\Pages;

use App\Filament\Resources\GenreGroups\GenreGroupResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewGenreGroup extends ViewRecord
{
    protected static string $resource = GenreGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
