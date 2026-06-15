<?php

namespace App\Filament\Resources\GenreGroups\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class GenreGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state): void {
                        if (($get('slug') ?? '') !== Str::slug((string) $old) && filled($get('slug'))) {
                            return;
                        }

                        $set('slug', Str::slug((string) $state));
                    })
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label('Slug')
                    ->helperText('Genere automatiquement a partir du nom.')
                    ->maxLength(255),
                TextInput::make('position')
                    ->label('Position')
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
            ]);
    }
}
