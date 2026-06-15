<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Models\Order;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('reference')
                    ->label('Reference'),
                TextEntry::make('user.full_name')
                    ->label('Utilisateur'),
                TextEntry::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (mixed $state): string => OrderStatus::normalize($state)?->label() ?? (string) $state)
                    ->color(fn (mixed $state): string => OrderStatus::normalize($state)?->color() ?? 'gray'),
                TextEntry::make('payment_method')
                    ->label('Paiement')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => Order::paymentMethodLabel($state)),
                TextEntry::make('phone_prefix')
                    ->label('Indicatif'),
                TextEntry::make('phone_number')
                    ->label('Telephone'),
                TextEntry::make('coupon_code')
                    ->label('Coupon'),
                TextEntry::make('subtotal')
                    ->label('Sous-total')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('coupon_discount')
                    ->label('Reduction')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('fee')
                    ->label('Frais')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('grand_total')
                    ->label('Total')
                    ->numeric(decimalPlaces: 2),
                TextEntry::make('currency')
                    ->label('Devise'),
                TextEntry::make('placed_at')
                    ->label('Passee le')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }
}
