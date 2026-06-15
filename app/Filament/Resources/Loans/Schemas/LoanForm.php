<?php

namespace App\Filament\Resources\Loans\Schemas;

use App\Enums\LoanStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;

class LoanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Emprunt')
                    ->columns(2)
                    ->components([
                        Select::make('user_id')
                            ->label('Utilisateur')
                            ->relationship('user', 'email')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('book_id')
                            ->label('Livre')
                            ->relationship('book', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('order_id')
                            ->label('Commande')
                            ->relationship('order', 'reference')
                            ->searchable()
                            ->preload(),
                        Select::make('status')
                            ->label('Statut')
                            ->options(LoanStatus::options())
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set, ?string $old) => self::syncLateMetrics($get, $set, $old))
                            ->required(),
                        DateTimePicker::make('starts_at')
                            ->label('Debut'),
                        DateTimePicker::make('pickup_at')
                            ->label('Retrait'),
                        DateTimePicker::make('due_at')
                            ->label('Echeance')
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set, ?string $old) => self::syncLateMetrics($get, $set, $old)),
                        DateTimePicker::make('returned_at')
                            ->label('Retour')
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set, ?string $old) => self::syncLateMetrics($get, $set, $old)),
                        Toggle::make('returned_on_time')
                            ->label('Retour a temps'),
                    ]),
                Section::make('Retard et penalite')
                    ->columns(2)
                    ->components([
                        TextInput::make('late_days')
                            ->label('Jours de retard')
                            ->numeric()
                            ->default(0)
                            ->helperText('Calcule automatiquement a partir de l\'echeance et du retour, sauf si vous remplacez la valeur.')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state): void {
                                $oldValue = (int) ($old ?? 0);
                                $currentFee = (int) ($get('late_fee') ?? 0);
                                $oldComputedFee = $oldValue * 200;

                                if ($currentFee !== $oldComputedFee && $currentFee !== 0) {
                                    return;
                                }

                                $set('late_fee', max(0, (int) ($state ?? 0)) * 200);
                            })
                            ->minValue(0),
                        TextInput::make('late_fee')
                            ->label('Penalite')
                            ->numeric()
                            ->default(0)
                            ->helperText('Calculee a 200 FCFA / jour tant que vous ne la remplacez pas.')
                            ->minValue(0),
                    ]),
                Section::make('Suivi')
                    ->columns(2)
                    ->components([
                        TextInput::make('renewals_count')
                            ->label('Renouvellements')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        DateTimePicker::make('renewal_requested_at')
                            ->label('Renouvellement demande'),
                        TextInput::make('delivery_method')
                            ->label('Mode de remise')
                            ->maxLength(50),
                        TextInput::make('pickup_location')
                            ->label('Lieu de retrait')
                            ->maxLength(255),
                        TextInput::make('contact_name')
                            ->label('Nom du contact')
                            ->maxLength(255),
                    ]),
            ]);
    }

    private static function syncLateMetrics(Get $get, Set $set, ?string $oldState = null): void
    {
        $currentLateDays = (int) ($get('late_days') ?? 0);
        $currentLateFee = (int) ($get('late_fee') ?? 0);

        $oldComputedDays = self::calculateLateDays(
            dueAt: $oldState && $get('due_at') !== $oldState ? $oldState : $get('due_at'),
            returnedAt: $oldState && $get('returned_at') !== $oldState ? $oldState : $get('returned_at'),
            status: $oldState && $get('status') !== $oldState ? $oldState : $get('status'),
        );
        $newLateDays = self::calculateLateDays(
            dueAt: $get('due_at'),
            returnedAt: $get('returned_at'),
            status: $get('status'),
        );

        $oldComputedFee = $oldComputedDays * 200;
        $newLateFee = $newLateDays * 200;

        if ($currentLateDays === 0 || $currentLateDays === $oldComputedDays) {
            $set('late_days', $newLateDays);
        }

        if ($currentLateFee === 0 || $currentLateFee === $oldComputedFee) {
            $set('late_fee', $newLateFee);
        }

        if ($get('returned_at')) {
            $set('returned_on_time', $newLateDays === 0);
        }
    }

    private static function calculateLateDays(mixed $dueAt, mixed $returnedAt, mixed $status): int
    {
        $due = self::parseDate($dueAt);

        if (! $due) {
            return 0;
        }

        $effectiveEnd = self::parseDate($returnedAt);

        if (! $effectiveEnd && LoanStatus::normalize($status) === LoanStatus::Overdue) {
            $effectiveEnd = now();
        }

        if (! $effectiveEnd || $effectiveEnd->lessThanOrEqualTo($due)) {
            return 0;
        }

        return (int) $due->diffInDays($effectiveEnd);
    }

    private static function parseDate(mixed $value): ?Carbon
    {
        if ($value instanceof Carbon) {
            return $value;
        }

        if (blank($value)) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }
}
