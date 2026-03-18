<?php

namespace App\Filament\Resources\ReadingProgress\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ReadingProgressTable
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
                TextColumn::make('current_page')
                    ->label('Page')
                    ->sortable(),
                TextColumn::make('percentage')
                    ->label('Progression')
                    ->numeric(decimalPlaces: 1)
                    ->suffix('%')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'in_progress' => 'En cours',
                        'completed' => 'Termine',
                        'paused' => 'En pause',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'paused' => 'warning',
                        default => 'primary',
                    }),
                TextColumn::make('last_read_at')
                    ->label('Derniere lecture')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'in_progress' => 'En cours',
                        'completed' => 'Termine',
                        'paused' => 'Pause',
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
