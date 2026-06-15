<?php

namespace App\Filament\Resources\Coupons\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CouponInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('code')
                    ->label('Code'),
                TextEntry::make('name')
                    ->label('Nom'),
                TextEntry::make('description')
                    ->label('Description'),
                TextEntry::make('discount_type')
                    ->label('Type')
                    ->badge(),
                TextEntry::make('discount_value')
                    ->label('Valeur')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('max_discount_amount')
                    ->label('Reduction max')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('min_subtotal')
                    ->label('Sous-total minimum')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('applies_to')
                    ->label('Cible')
                    ->badge(),
                IconEntry::make('is_active')
                    ->label('Actif')
                    ->boolean(),
                TextEntry::make('starts_at')
                    ->label('Debut')
                    ->dateTime('d/m/Y H:i'),
                TextEntry::make('ends_at')
                    ->label('Fin')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }
}
