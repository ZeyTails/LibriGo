<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar')
                    ->label('Photo')
                    ->disk('public')
                    ->circular()
                    ->imageSize(40),
                TextColumn::make('first_name')
                    ->label('Prenom')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('last_name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('username')
                    ->label('Nom utilisateur')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'Student' => 'Etudiant',
                        'Teacher' => 'Enseignant',
                        'Moderator' => 'Moderateur',
                        'Admin' => 'Admin',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Student' => 'gray',
                        'Teacher' => 'primary',
                        'Moderator' => 'warning',
                        'Admin' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'online' => 'En ligne',
                        'offline' => 'Hors ligne',
                        'banned' => 'Bloque',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'online' => 'success',
                        'offline' => 'gray',
                        'banned' => 'danger',
                        default => 'gray',
                    }),
                IconColumn::make('email_verified_at')
                    ->label('Verifie')
                    ->boolean()
                    ->getStateUsing(fn ($record): bool => filled($record->email_verified_at)),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->options([
                        'Student' => 'Etudiant',
                        'Teacher' => 'Enseignant',
                        'Moderator' => 'Moderateur',
                        'Admin' => 'Admin',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'online' => 'En ligne',
                        'offline' => 'Hors ligne',
                        'banned' => 'Bloque',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
