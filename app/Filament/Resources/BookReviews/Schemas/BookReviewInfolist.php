<?php

namespace App\Filament\Resources\BookReviews\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BookReviewInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('book.title')
                    ->label('Livre'),
                TextEntry::make('user.full_name')
                    ->label('Utilisateur'),
                TextEntry::make('rating')
                    ->label('Note')
                    ->badge(),
                TextEntry::make('comment')
                    ->label('Commentaire'),
                TextEntry::make('created_at')
                    ->label('Ajoute le')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }
}
