<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profil')
                    ->components([
                        ImageEntry::make('banner')
                            ->label('Banniere')
                            ->disk('public')
                            ->height(180),
                        ImageEntry::make('avatar')
                            ->label('Photo de profil')
                            ->disk('public')
                            ->circular(),
                        TextEntry::make('full_name')
                            ->label('Nom complet')
                            ->state(fn ($record): string => $record->full_name),
                        TextEntry::make('username')
                            ->label('Nom utilisateur'),
                        TextEntry::make('email')
                            ->label('Email'),
                        TextEntry::make('phone')
                            ->label('Telephone'),
                        TextEntry::make('bio')
                            ->label('Bio'),
                    ]),
                Section::make('Acces')
                    ->components([
                        TextEntry::make('role')
                            ->label('Role')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'Student' => 'Etudiant',
                                'Teacher' => 'Enseignant',
                                'Moderator' => 'Moderateur',
                                'Admin' => 'Admin',
                                default => $state,
                            }),
                        TextEntry::make('status')
                            ->label('Statut')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'online' => 'En ligne',
                                'offline' => 'Hors ligne',
                                'banned' => 'Bloque',
                                default => $state,
                            }),
                        IconEntry::make('email_verified_at')
                            ->label('Email verifie')
                            ->boolean()
                            ->state(fn ($record): bool => filled($record->email_verified_at)),
                        TextEntry::make('registered_at')
                            ->label('Inscrit le')
                            ->dateTime('d/m/Y H:i'),
                        TextEntry::make('last_login')
                            ->label('Derniere connexion')
                            ->dateTime('d/m/Y H:i'),
                    ]),
            ]);
    }
}
