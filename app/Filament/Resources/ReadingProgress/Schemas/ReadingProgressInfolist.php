<?php

namespace App\Filament\Resources\ReadingProgress\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReadingProgressInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('book.title')
                    ->label('Livre'),
                TextEntry::make('user.full_name')
                    ->label('Utilisateur'),
                TextEntry::make('current_page')
                    ->label('Page actuelle'),
                TextEntry::make('page_count')
                    ->label('Nombre de pages'),
                TextEntry::make('percentage')
                    ->label('Progression')
                    ->numeric(decimalPlaces: 1)
                    ->suffix('%'),
                TextEntry::make('status')
                    ->label('Statut')
                    ->badge(),
                TextEntry::make('total_time_ms')
                    ->label('Temps total (ms)'),
                TextEntry::make('session_time_ms')
                    ->label('Temps session (ms)'),
                TextEntry::make('last_read_at')
                    ->label('Derniere lecture')
                    ->dateTime('d/m/Y H:i'),
                TextEntry::make('started_at')
                    ->label('Commence le')
                    ->dateTime('d/m/Y H:i'),
                TextEntry::make('completed_at')
                    ->label('Termine le')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }
}
