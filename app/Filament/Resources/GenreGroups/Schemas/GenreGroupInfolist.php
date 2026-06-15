<?php

namespace App\Filament\Resources\GenreGroups\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class GenreGroupInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Nom'),
                TextEntry::make('slug')
                    ->label('Slug'),
                TextEntry::make('position')
                    ->label('Position'),
                TextEntry::make('created_at')
                    ->label('Cree le')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }
}
