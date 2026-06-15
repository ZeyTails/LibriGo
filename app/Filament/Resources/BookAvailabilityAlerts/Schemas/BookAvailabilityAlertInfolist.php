<?php

namespace App\Filament\Resources\BookAvailabilityAlerts\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BookAvailabilityAlertInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('book.title')
                    ->label('Livre'),
                TextEntry::make('user.full_name')
                    ->label('Utilisateur'),
                TextEntry::make('notified_at')
                    ->label('Notifie le')
                    ->dateTime('d/m/Y H:i'),
                IconEntry::make('notified_at')
                    ->label('Envoye')
                    ->boolean()
                    ->getStateUsing(fn ($record): bool => filled($record->notified_at)),
            ]);
    }
}
