<?php

namespace App\Filament\Resources\Books\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover')
                    ->label('Couverture')
                    ->disk('public')
                    ->square()
                    ->imageSize(56),
                TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('author')
                    ->label('Auteur')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Categorie')
                    ->sortable(),
                TextColumn::make('genre.name')
                    ->label('Genre')
                    ->sortable(),
                TextColumn::make('edition_type')
                    ->label('Edition')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Numerique' ? 'info' : 'warning'),
                IconColumn::make('digital.file_path')
                    ->label('Fichier')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-text')
                    ->falseIcon('heroicon-o-minus-circle')
                    ->tooltip(fn ($record): string => filled($record->digital?->original_filename) ? $record->digital->original_filename : 'Aucun fichier numerique'),
                TextColumn::make('price')
                    ->label('Prix')
                    ->numeric()
                    ->suffix(' FCFA')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Mis a jour')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('edition_type')
                    ->label('Edition')
                    ->options([
                        'Papier' => 'Papier',
                        'Numerique' => 'Numerique',
                    ]),
                SelectFilter::make('category_id')
                    ->label('Categorie')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('genre_id')
                    ->label('Genre')
                    ->relationship('genre', 'name')
                    ->searchable()
                    ->preload(),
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
