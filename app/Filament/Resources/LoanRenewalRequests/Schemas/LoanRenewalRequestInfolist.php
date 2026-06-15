<?php

namespace App\Filament\Resources\LoanRenewalRequests\Schemas;

use App\Models\LoanRenewalRequest;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LoanRenewalRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Demande')
                    ->components([
                        TextEntry::make('loan.id')
                            ->label('Emprunt'),
                        TextEntry::make('loan.book.title')
                            ->label('Livre'),
                        TextEntry::make('requester.full_name')
                            ->label('Demandeur'),
                        TextEntry::make('requested_days')
                            ->label('Jours demandes'),
                        TextEntry::make('current_due_at')
                            ->label('Echeance au moment de la demande')
                            ->dateTime('d/m/Y H:i'),
                        TextEntry::make('requested_due_at')
                            ->label('Nouvelle echeance demandee')
                            ->dateTime('d/m/Y H:i'),
                        TextEntry::make('reason')
                            ->label('Motif')
                            ->placeholder('Aucun motif fourni.'),
                    ]),
                Section::make('Traitement')
                    ->components([
                        TextEntry::make('status')
                            ->label('Statut')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => LoanRenewalRequest::statusLabel($state))
                            ->color(fn (?string $state): string => LoanRenewalRequest::statusColor($state)),
                        TextEntry::make('reviewer.full_name')
                            ->label('Traitee par')
                            ->placeholder('Non traitee'),
                        TextEntry::make('reviewed_at')
                            ->label('Traitee le')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('Non traitee'),
                        TextEntry::make('admin_note')
                            ->label('Note admin')
                            ->placeholder('Aucune note.'),
                    ]),
            ]);
    }
}
