<?php

namespace App\Filament\Resources\LoanRenewalRequests\Tables;

use App\Enums\LoanStatus;
use App\Models\LoanRenewalRequest;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class LoanRenewalRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('loan.id')
                    ->label('Emprunt')
                    ->sortable(),
                TextColumn::make('loan.book.title')
                    ->label('Livre')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('requester.email')
                    ->label('Demandeur')
                    ->searchable(),
                TextColumn::make('requested_days')
                    ->label('Jours')
                    ->sortable(),
                TextColumn::make('current_due_at')
                    ->label('Echeance actuelle')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('requested_due_at')
                    ->label('Echeance demandee')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => LoanRenewalRequest::statusLabel($state))
                    ->color(fn (?string $state): string => LoanRenewalRequest::statusColor($state)),
                TextColumn::make('created_at')
                    ->label('Demandee le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(LoanRenewalRequest::statusOptions()),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approuver')
                    ->icon(Heroicon::OutlinedCheckBadge)
                    ->color('success')
                    ->iconButton()
                    ->tooltip('Approuver la prolongation')
                    ->visible(fn (LoanRenewalRequest $record): bool => self::canBeApproved($record))
                    ->schema([
                        Textarea::make('admin_note')
                            ->label('Note admin')
                            ->rows(4),
                    ])
                    ->action(function (LoanRenewalRequest $record, array $data): void {
                        DB::transaction(function () use ($record, $data): void {
                            $loan = $record->loan()->lockForUpdate()->firstOrFail();
                            $newDueAt = $record->requested_due_at ?? $loan->due_at?->copy()->addDays($record->requested_days);

                            $loan->update([
                                'due_at' => $newDueAt,
                                'renewals_count' => (int) $loan->renewals_count + 1,
                                'renewal_requested_at' => $record->created_at,
                            ]);

                            $record->update([
                                'status' => 'approved',
                                'reviewed_by_user_id' => auth()->id(),
                                'reviewed_at' => now(),
                                'admin_note' => $data['admin_note'] ?: $record->admin_note,
                            ]);
                        });
                    })
                    ->successNotificationTitle('Prolongation approuvee'),
                Action::make('reject')
                    ->label('Refuser')
                    ->icon(Heroicon::OutlinedXMark)
                    ->color('danger')
                    ->iconButton()
                    ->tooltip('Refuser la prolongation')
                    ->visible(fn (LoanRenewalRequest $record): bool => $record->status === 'pending')
                    ->schema([
                        Textarea::make('admin_note')
                            ->label('Motif / note admin')
                            ->rows(4)
                            ->required(),
                    ])
                    ->action(function (LoanRenewalRequest $record, array $data): void {
                        $record->update([
                            'status' => 'rejected',
                            'reviewed_by_user_id' => auth()->id(),
                            'reviewed_at' => now(),
                            'admin_note' => $data['admin_note'],
                        ]);
                    })
                    ->successNotificationTitle('Prolongation refusee'),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approveSelected')
                        ->label('Approuver')
                        ->icon(Heroicon::OutlinedCheckBadge)
                        ->color('success')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $records->each(function (LoanRenewalRequest $record): void {
                                if (! self::canBeApproved($record)) {
                                    return;
                                }

                                DB::transaction(function () use ($record): void {
                                    $loan = $record->loan()->lockForUpdate()->firstOrFail();
                                    $newDueAt = $record->requested_due_at ?? $loan->due_at?->copy()->addDays($record->requested_days);

                                    $loan->update([
                                        'due_at' => $newDueAt,
                                        'renewals_count' => (int) $loan->renewals_count + 1,
                                        'renewal_requested_at' => $record->created_at,
                                    ]);

                                    $record->update([
                                        'status' => 'approved',
                                        'reviewed_by_user_id' => auth()->id(),
                                        'reviewed_at' => now(),
                                    ]);
                                });
                            });
                        })
                        ->successNotificationTitle('Prolongations approuvees'),
                    BulkAction::make('rejectSelected')
                        ->label('Refuser')
                        ->icon(Heroicon::OutlinedXMark)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $records->each(function (LoanRenewalRequest $record): void {
                                if ($record->status !== 'pending') {
                                    return;
                                }

                                $record->update([
                                    'status' => 'rejected',
                                    'reviewed_by_user_id' => auth()->id(),
                                    'reviewed_at' => now(),
                                ]);
                            });
                        })
                        ->successNotificationTitle('Prolongations refusees'),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function canBeApproved(LoanRenewalRequest $record): bool
    {
        $loanStatus = LoanStatus::normalize($record->loan?->status);

        return $record->status === 'pending'
            && in_array($loanStatus, [LoanStatus::Reserved, LoanStatus::Active], true)
            && filled($record->loan?->due_at);
    }
}
