<?php

namespace App\Filament\Resources\LoanRenewalRequests\Schemas;

use App\Models\LoanRenewalRequest;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LoanRenewalRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Demande')
                    ->columns(2)
                    ->components([
                        Select::make('loan_id')
                            ->label('Emprunt')
                            ->relationship('loan', 'id')
                            ->disabled()
                            ->dehydrated(false),
                        Select::make('user_id')
                            ->label('Demandeur')
                            ->relationship('requester', 'email')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('requested_days')
                            ->label('Jours demandes')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(false),
                        DateTimePicker::make('current_due_at')
                            ->label('Echeance au moment de la demande')
                            ->disabled()
                            ->dehydrated(false),
                        DateTimePicker::make('requested_due_at')
                            ->label('Nouvelle echeance demandee')
                            ->disabled()
                            ->dehydrated(false),
                        Textarea::make('reason')
                            ->label('Motif')
                            ->rows(4)
                            ->columnSpanFull()
                            ->disabled()
                            ->dehydrated(false),
                    ]),
                Section::make('Traitement admin')
                    ->columns(2)
                    ->components([
                        Select::make('status')
                            ->label('Statut')
                            ->options(LoanRenewalRequest::statusOptions())
                            ->required(),
                        Select::make('reviewed_by_user_id')
                            ->label('Traitee par')
                            ->relationship('reviewer', 'email')
                            ->disabled()
                            ->dehydrated(false),
                        DateTimePicker::make('reviewed_at')
                            ->label('Traitee le')
                            ->disabled()
                            ->dehydrated(false),
                        Textarea::make('admin_note')
                            ->label('Note admin')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
