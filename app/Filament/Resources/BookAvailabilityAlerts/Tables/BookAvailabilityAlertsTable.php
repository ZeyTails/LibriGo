<?php

namespace App\Filament\Resources\BookAvailabilityAlerts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BookAvailabilityAlertsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('book.title')
                    ->label('Livre')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('user.email')
                    ->label('Utilisateur')
                    ->searchable(),
                TextColumn::make('notified_at')
                    ->label('Notifie le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                IconColumn::make('notified_at')
                    ->label('Envoye')
                    ->boolean()
                    ->getStateUsing(fn ($record): bool => filled($record->notified_at)),
            ])
            ->filters([
                //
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
