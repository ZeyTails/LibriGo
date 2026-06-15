<?php

namespace App\Filament\Resources\BookReviews\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BookReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('book_id')
                    ->label('Livre')
                    ->relationship('book', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('user_id')
                    ->label('Utilisateur')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('rating')
                    ->label('Note')
                    ->options([
                        1 => '1 - Tres faible',
                        2 => '2 - Faible',
                        3 => '3 - Correct',
                        4 => '4 - Bon',
                        5 => '5 - Excellent',
                    ])
                    ->required(),
                Textarea::make('comment')
                    ->label('Commentaire')
                    ->rows(5),
            ]);
    }
}
