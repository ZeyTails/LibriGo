<?php

namespace App\Filament\Resources\Coupons\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(64),
                TextInput::make('name')
                    ->label('Nom')
                    ->maxLength(255),
                Textarea::make('description')
                    ->label('Description')
                    ->rows(4),
                Select::make('discount_type')
                    ->label('Type de reduction')
                    ->options([
                        'percent' => 'Pourcentage',
                        'fixed' => 'Montant fixe',
                    ])
                    ->default('percent')
                    ->required(),
                TextInput::make('discount_value')
                    ->label('Valeur reduction')
                    ->numeric()
                    ->required()
                    ->minValue(0),
                TextInput::make('max_discount_amount')
                    ->label('Reduction max')
                    ->numeric()
                    ->minValue(0),
                TextInput::make('min_subtotal')
                    ->label('Sous-total minimum')
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
                Select::make('applies_to')
                    ->label('S applique a')
                    ->options([
                        'all' => 'Tous',
                        'physical' => 'Physique',
                        'digital' => 'Numerique',
                    ])
                    ->default('all')
                    ->required(),
                TextInput::make('usage_limit')
                    ->label('Limite totale')
                    ->numeric()
                    ->minValue(1),
                TextInput::make('usage_limit_per_user')
                    ->label('Limite par utilisateur')
                    ->numeric()
                    ->minValue(1),
                Toggle::make('is_active')
                    ->label('Actif')
                    ->default(true),
                DateTimePicker::make('starts_at')
                    ->label('Debut'),
                DateTimePicker::make('ends_at')
                    ->label('Fin'),
            ]);
    }
}
