<?php

namespace App\Filament\Resources\GenreGroups\Pages;

use App\Filament\Resources\GenreGroups\GenreGroupResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditGenreGroup extends EditRecord
{
    protected static string $resource = GenreGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
