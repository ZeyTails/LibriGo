<?php

namespace App\Filament\Resources\Coupons\RelationManagers;

use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CouponUsagesRelationManager extends RelationManager
{
    protected static string $relationship = 'usages';

    protected static ?string $title = 'Utilisations';

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.full_name')
                    ->label('Utilisateur'),
                TextEntry::make('order.reference')
                    ->label('Commande'),
                TextEntry::make('discount_amount')
                    ->label('Montant reduit')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('used_at')
                    ->label('Utilise le')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.email')
                    ->label('Utilisateur')
                    ->searchable(),
                TextColumn::make('order.reference')
                    ->label('Commande')
                    ->searchable(),
                TextColumn::make('discount_amount')
                    ->label('Montant reduit')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('used_at')
                    ->label('Utilise le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
