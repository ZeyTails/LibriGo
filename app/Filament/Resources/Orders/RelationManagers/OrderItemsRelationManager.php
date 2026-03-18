<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrderItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Lignes de commande';

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title')
                    ->label('Titre'),
                TextEntry::make('book.title')
                    ->label('Livre lie'),
                TextEntry::make('type')
                    ->label('Type')
                    ->badge(),
                TextEntry::make('author')
                    ->label('Auteur'),
                TextEntry::make('year')
                    ->label('Annee'),
                TextEntry::make('days')
                    ->label('Jours'),
                TextEntry::make('unit_price')
                    ->label('Prix unitaire')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('price_per_day')
                    ->label('Prix / jour')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('discount_rate')
                    ->label('Reduction')
                    ->numeric(decimalPlaces: 4),
                TextEntry::make('line_total')
                    ->label('Total ligne')
                    ->numeric(decimalPlaces: 2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge(),
                TextColumn::make('days')
                    ->label('Jours')
                    ->sortable(),
                TextColumn::make('unit_price')
                    ->label('Prix unitaire')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('line_total')
                    ->label('Total')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
