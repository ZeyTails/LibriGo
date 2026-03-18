<?php

namespace App\Filament\Resources\Genres\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class GenreInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Nom'),
                TextEntry::make('group.name')
                    ->label('Groupe'),
                TextEntry::make('created_at')
                    ->label('Cree le')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }
}
