<?php

namespace App\Filament\Resources\Loans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LoanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('Identifiant'),
                TextEntry::make('book.title')
                    ->label('Livre'),
                TextEntry::make('user.full_name')
                    ->label('Utilisateur'),
                TextEntry::make('status')
                    ->label('Statut')
                    ->badge(),
                TextEntry::make('starts_at')
                    ->label('Debut')
                    ->dateTime('d/m/Y H:i'),
                TextEntry::make('pickup_at')
                    ->label('Retrait')
                    ->dateTime('d/m/Y H:i'),
                TextEntry::make('due_at')
                    ->label('Echeance')
                    ->dateTime('d/m/Y H:i'),
                TextEntry::make('returned_at')
                    ->label('Retour')
                    ->dateTime('d/m/Y H:i'),
                TextEntry::make('late_days')
                    ->label('Jours de retard'),
                TextEntry::make('late_fee')
                    ->label('Penalite'),
                TextEntry::make('delivery_method')
                    ->label('Mode de remise'),
                TextEntry::make('pickup_location')
                    ->label('Lieu de retrait'),
                TextEntry::make('contact_name')
                    ->label('Contact'),
            ]);
    }
}
