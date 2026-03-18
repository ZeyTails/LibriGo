<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use App\Models\Order;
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

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->label('Reference')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.email')
                    ->label('Utilisateur')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (mixed $state): string => OrderStatus::normalize($state)?->label() ?? (string) $state)
                    ->color(fn (mixed $state): string => OrderStatus::normalize($state)?->color() ?? 'gray'),
                TextColumn::make('payment_method')
                    ->label('Paiement')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => Order::paymentMethodLabel($state))
                    ->sortable(),
                TextColumn::make('grand_total')
                    ->label('Total')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('currency')
                    ->label('Devise'),
                TextColumn::make('placed_at')
                    ->label('Passee le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(OrderStatus::options()),
                SelectFilter::make('payment_method')
                    ->options(Order::paymentMethodOptions()),
            ])
            ->recordActions([
                Action::make('markPaid')
                    ->label('Payer')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->iconButton()
                    ->tooltip('Marquer comme payee')
                    ->requiresConfirmation()
                    ->visible(function (Order $record): bool {
                        return in_array(self::normalizeStatus($record->status), [OrderStatus::Pending, OrderStatus::AwaitingPayment], true);
                    })
                    ->action(fn (Order $record) => $record->update([
                        'status' => OrderStatus::Paid,
                        'placed_at' => $record->placed_at ?? now(),
                    ]))
                    ->successNotificationTitle('Commande marquee comme payee'),
                Action::make('markCompleted')
                    ->label('Terminer')
                    ->icon(Heroicon::OutlinedTruck)
                    ->color('primary')
                    ->iconButton()
                    ->tooltip('Terminer la commande')
                    ->requiresConfirmation()
                    ->visible(fn (Order $record): bool => self::normalizeStatus($record->status) === OrderStatus::Paid)
                    ->action(fn (Order $record) => $record->update([
                        'status' => OrderStatus::Completed,
                        'placed_at' => $record->placed_at ?? now(),
                    ]))
                    ->successNotificationTitle('Commande terminee'),
                Action::make('cancel')
                    ->label('Annuler')
                    ->icon(Heroicon::OutlinedXMark)
                    ->color('danger')
                    ->iconButton()
                    ->tooltip('Annuler la commande')
                    ->requiresConfirmation()
                    ->visible(function (Order $record): bool {
                        return in_array(self::normalizeStatus($record->status), [OrderStatus::Pending, OrderStatus::AwaitingPayment], true);
                    })
                    ->action(fn (Order $record) => $record->update([
                        'status' => OrderStatus::Cancelled,
                    ]))
                    ->successNotificationTitle('Commande annulee'),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markPaidSelected')
                        ->label('Marquer payees')
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->color('success')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $records->each(function (Order $record): void {
                                if (! in_array(self::normalizeStatus($record->status), [OrderStatus::Pending, OrderStatus::AwaitingPayment], true)) {
                                    return;
                                }

                                $record->update([
                                    'status' => OrderStatus::Paid,
                                    'placed_at' => $record->placed_at ?? now(),
                                ]);
                            });
                        })
                        ->successNotificationTitle('Selection marquee payee'),
                    BulkAction::make('markCompletedSelected')
                        ->label('Terminer')
                        ->icon(Heroicon::OutlinedTruck)
                        ->color('primary')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $records->each(function (Order $record): void {
                                if (self::normalizeStatus($record->status) !== OrderStatus::Paid) {
                                    return;
                                }

                                $record->update([
                                    'status' => OrderStatus::Completed,
                                    'placed_at' => $record->placed_at ?? now(),
                                ]);
                            });
                        })
                        ->successNotificationTitle('Selection terminee'),
                    BulkAction::make('cancelSelected')
                        ->label('Annuler')
                        ->icon(Heroicon::OutlinedXMark)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $records->each(function (Order $record): void {
                                if (! in_array(self::normalizeStatus($record->status), [OrderStatus::Pending, OrderStatus::AwaitingPayment], true)) {
                                    return;
                                }

                                $record->update([
                                    'status' => OrderStatus::Cancelled,
                                ]);
                            });
                        })
                        ->successNotificationTitle('Selection annulee'),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function normalizeStatus(mixed $state): ?OrderStatus
    {
        return OrderStatus::normalize($state);
    }
}
