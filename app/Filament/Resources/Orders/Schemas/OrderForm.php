<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Models\Coupon;
use App\Models\Order;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Commande')
                    ->columns(2)
                    ->components([
                        Select::make('user_id')
                            ->label('Utilisateur')
                            ->relationship('user', 'email')
                            ->searchable()
                            ->preload(),
                        TextInput::make('reference')
                            ->label('Reference')
                            ->required()
                            ->default(fn (): string => Order::makeReference())
                            ->helperText('Generee automatiquement, modifiable si besoin.')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('status')
                            ->label('Statut')
                            ->options(OrderStatus::options())
                            ->default(OrderStatus::Pending->value)
                            ->required(),
                        DateTimePicker::make('placed_at')
                            ->label('Passee le')
                            ->default(now()),
                    ]),
                Section::make('Paiement')
                    ->columns(3)
                    ->components([
                        Select::make('payment_method')
                            ->label('Moyen de paiement')
                            ->options(Order::paymentMethodOptions())
                            ->default('wave')
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                                if (($state ?? 'wave') === 'physical') {
                                    $set('phone_prefix', null);
                                    $set('phone_number', null);

                                    return;
                                }

                                $currentPrefix = $get('phone_prefix');
                                $defaultPrefix = Order::defaultPhonePrefix($state);

                                if (blank($currentPrefix) || in_array($currentPrefix, ['07', '05', '01'], true)) {
                                    $set('phone_prefix', $defaultPrefix);
                                }
                            })
                            ->required()
                            ->helperText('Wave, Orange, MTN, Moov ou paiement physique.'),
                        TextInput::make('phone_prefix')
                            ->label('Indicatif')
                            ->maxLength(4)
                            ->placeholder('07')
                            ->hidden(fn (Get $get): bool => ($get('payment_method') ?? 'wave') === 'physical'),
                        TextInput::make('phone_number')
                            ->label('Telephone')
                            ->maxLength(16)
                            ->placeholder('0700000000')
                            ->hidden(fn (Get $get): bool => ($get('payment_method') ?? 'wave') === 'physical'),
                    ]),
                Section::make('Coupon')
                    ->columns(2)
                    ->components([
                        Select::make('coupon_id')
                            ->label('Coupon')
                            ->relationship('coupon', 'code')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (Set $set, mixed $state): void {
                                $set('coupon_code', filled($state) ? Coupon::query()->find($state)?->code : null);
                            }),
                        TextInput::make('coupon_code')
                            ->label('Code coupon')
                            ->maxLength(64),
                    ]),
                Section::make('Montants')
                    ->columns(3)
                    ->components([
                        TextInput::make('subtotal')
                            ->label('Sous-total')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        TextInput::make('coupon_discount')
                            ->label('Reduction')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        TextInput::make('fee')
                            ->label('Frais')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        TextInput::make('fee_rate')
                            ->label('Taux frais')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        TextInput::make('grand_total')
                            ->label('Total')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        TextInput::make('currency')
                            ->label('Devise')
                            ->default('XOF')
                            ->required()
                            ->maxLength(8),
                    ]),
            ]);
    }
}
