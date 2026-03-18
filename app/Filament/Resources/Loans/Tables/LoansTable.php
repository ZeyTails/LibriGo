<?php

namespace App\Filament\Resources\Loans\Tables;

use App\Enums\LoanStatus;
use App\Models\Loan;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class LoansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                TextColumn::make('book.title')
                    ->label('Livre')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('user.email')
                    ->label('Utilisateur')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (mixed $state): string => LoanStatus::normalize($state)?->label() ?? (string) $state)
                    ->color(fn (mixed $state): string => LoanStatus::normalize($state)?->color() ?? 'gray'),
                TextColumn::make('due_at')
                    ->label('Echeance')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('returned_at')
                    ->label('Retour')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('late_days')
                    ->label('Retard')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('late_fee')
                    ->label('Penalite')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(LoanStatus::options()),
            ])
            ->recordActions([
                Action::make('activate')
                    ->label('Activer')
                    ->icon(Heroicon::OutlinedPlay)
                    ->color('primary')
                    ->iconButton()
                    ->tooltip('Activer l\'emprunt')
                    ->requiresConfirmation()
                    ->visible(fn (Loan $record): bool => self::normalizeStatus($record->status) === LoanStatus::Reserved)
                    ->action(fn (Loan $record) => $record->update([
                        'status' => LoanStatus::Active,
                        'starts_at' => $record->starts_at ?? now(),
                    ]))
                    ->successNotificationTitle('Emprunt active'),
                Action::make('markOverdue')
                    ->label('Retard')
                    ->icon(Heroicon::OutlinedClock)
                    ->color('warning')
                    ->iconButton()
                    ->tooltip('Marquer en retard')
                    ->requiresConfirmation()
                    ->visible(fn (Loan $record): bool => self::normalizeStatus($record->status) === LoanStatus::Active)
                    ->action(function (Loan $record): void {
                        $now = now();
                        $lateDays = $record->due_at?->isPast() ? (int) $record->due_at->diffInDays($now) : 0;

                        $record->update([
                            'status' => LoanStatus::Overdue,
                            'late_days' => max($record->late_days, $lateDays),
                        ]);
                    })
                    ->successNotificationTitle('Emprunt marque en retard'),
                Action::make('markReturned')
                    ->label('Retour')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->iconButton()
                    ->tooltip('Marquer comme retourne')
                    ->requiresConfirmation()
                    ->visible(function (Loan $record): bool {
                        return in_array(self::normalizeStatus($record->status), [LoanStatus::Active, LoanStatus::Overdue], true);
                    })
                    ->action(function (Loan $record): void {
                        $returnedAt = now();
                        $lateDays = $record->due_at?->isBefore($returnedAt) ? (int) $record->due_at->diffInDays($returnedAt) : 0;

                        $record->update([
                            'status' => LoanStatus::Returned,
                            'returned_at' => $record->returned_at ?? $returnedAt,
                            'returned_on_time' => $lateDays === 0,
                            'late_days' => max($record->late_days, $lateDays),
                        ]);
                    })
                    ->successNotificationTitle('Emprunt retourne'),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('activateSelected')
                        ->label('Activer')
                        ->icon(Heroicon::OutlinedPlay)
                        ->color('primary')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $records->each(function (Loan $record): void {
                                if (LoanStatus::normalize($record->status) !== LoanStatus::Reserved) {
                                    return;
                                }

                                $record->update([
                                    'status' => LoanStatus::Active,
                                    'starts_at' => $record->starts_at ?? now(),
                                ]);
                            });
                        })
                        ->successNotificationTitle('Selection activee'),
                    BulkAction::make('markOverdueSelected')
                        ->label('Passer en retard')
                        ->icon(Heroicon::OutlinedClock)
                        ->color('warning')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $records->each(function (Loan $record): void {
                                if (LoanStatus::normalize($record->status) !== LoanStatus::Active) {
                                    return;
                                }

                                $now = now();
                                $lateDays = $record->due_at?->isPast() ? (int) $record->due_at->diffInDays($now) : 0;

                                $record->update([
                                    'status' => LoanStatus::Overdue,
                                    'late_days' => max($record->late_days, $lateDays),
                                ]);
                            });
                        })
                        ->successNotificationTitle('Selection marquee en retard'),
                    BulkAction::make('markReturnedSelected')
                        ->label('Marquer retournes')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->color('success')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $records->each(function (Loan $record): void {
                                if (! in_array(LoanStatus::normalize($record->status), [LoanStatus::Active, LoanStatus::Overdue], true)) {
                                    return;
                                }

                                $returnedAt = now();
                                $lateDays = $record->due_at?->isBefore($returnedAt) ? (int) $record->due_at->diffInDays($returnedAt) : 0;

                                $record->update([
                                    'status' => LoanStatus::Returned,
                                    'returned_at' => $record->returned_at ?? $returnedAt,
                                    'returned_on_time' => $lateDays === 0,
                                    'late_days' => max($record->late_days, $lateDays),
                                ]);
                            });
                        })
                        ->successNotificationTitle('Selection marquee retournee'),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function normalizeStatus(mixed $state): ?LoanStatus
    {
        return LoanStatus::normalize($state);
    }
}
