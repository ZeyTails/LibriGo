<?php

namespace App\Filament\Resources\Genres\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GenreForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom')
                    ->required()
                    ->maxLength(255),
                Select::make('genre_group_id')
                    ->label('Groupe de genres')
                    ->relationship('group', 'name')
                    ->searchable()
                    ->preload(),
            ]);
    }
}
