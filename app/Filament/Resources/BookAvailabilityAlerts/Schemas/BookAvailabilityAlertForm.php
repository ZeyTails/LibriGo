<?php

namespace App\Filament\Resources\BookAvailabilityAlerts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class BookAvailabilityAlertForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('book_id')
                    ->label('Livre')
                    ->relationship('book', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('user_id')
                    ->label('Utilisateur')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload()
                    ->required(),
                DateTimePicker::make('notified_at')
                    ->label('Notifie le'),
            ]);
    }
}
