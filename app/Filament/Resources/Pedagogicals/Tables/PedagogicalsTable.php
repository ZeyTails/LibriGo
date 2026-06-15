<?php

namespace App\Filament\Resources\Pedagogicals\Tables;

use App\Filament\Resources\Pedagogicals\Schemas\PedagogicalForm;
use App\Models\PedagogicalResource;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class PedagogicalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover')
                    ->label('Visuel')
                    ->disk('public')
                    ->square()
                    ->imageSize(56),
                TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                TextColumn::make('uploader.email')
                    ->label('Ajoute par')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Categorie')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => PedagogicalForm::typeOptions()[$state ?? ''] ?? (string) $state),
                TextColumn::make('visibility')
                    ->label('Visibilite')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => self::getVisibilityLabel($state))
                    ->color(fn (?string $state): string => self::getVisibilityColor($state)),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => self::getStatusLabel($state))
                    ->color(fn (?string $state): string => self::getStatusColor($state)),
                IconColumn::make('file_path')
                    ->label('Fichier')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-text')
                    ->falseIcon('heroicon-o-minus-circle')
                    ->tooltip(fn (PedagogicalResource $record): string => $record->original_filename ?: 'Aucun fichier principal'),
                IconColumn::make('is_downloadable')
                    ->label('Telechargeable')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('visibility')
                    ->options(PedagogicalForm::visibilityOptions()),
                SelectFilter::make('status')
                    ->options(PedagogicalForm::statusOptions()),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approuver')
                    ->icon(Heroicon::OutlinedCheckBadge)
                    ->color('success')
                    ->iconButton()
                    ->tooltip('Approuver la ressource')
                    ->requiresConfirmation()
                    ->visible(fn (PedagogicalResource $record): bool => in_array($record->status, ['draft', 'pending', 'rejected'], true))
                    ->action(fn (PedagogicalResource $record) => $record->update([
                        'status' => 'approved',
                        'published_at' => $record->published_at ?? now(),
                    ]))
                    ->successNotificationTitle('Ressource approuvee'),
                Action::make('reject')
                    ->label('Rejeter')
                    ->icon(Heroicon::OutlinedXMark)
                    ->color('danger')
                    ->iconButton()
                    ->tooltip('Rejeter la ressource')
                    ->requiresConfirmation()
                    ->visible(fn (PedagogicalResource $record): bool => in_array($record->status, ['draft', 'pending'], true))
                    ->action(fn (PedagogicalResource $record) => $record->update([
                        'status' => 'rejected',
                    ]))
                    ->successNotificationTitle('Ressource rejetee'),
                Action::make('archive')
                    ->label('Archiver')
                    ->icon(Heroicon::OutlinedArchiveBoxXMark)
                    ->color('gray')
                    ->iconButton()
                    ->tooltip('Archiver la ressource')
                    ->requiresConfirmation()
                    ->visible(fn (PedagogicalResource $record): bool => $record->status !== 'archived')
                    ->action(fn (PedagogicalResource $record) => $record->update([
                        'status' => 'archived',
                    ]))
                    ->successNotificationTitle('Ressource archivee'),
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
                            $records->each(function (PedagogicalResource $record): void {
                                if (! in_array($record->status, ['draft', 'pending', 'rejected'], true)) {
                                    return;
                                }

                                $record->update([
                                    'status' => 'approved',
                                    'published_at' => $record->published_at ?? now(),
                                ]);
                            });
                        })
                        ->successNotificationTitle('Selection approuvee'),
                    BulkAction::make('rejectSelected')
                        ->label('Rejeter')
                        ->icon(Heroicon::OutlinedXMark)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $records->each(function (PedagogicalResource $record): void {
                                if (! in_array($record->status, ['draft', 'pending'], true)) {
                                    return;
                                }

                                $record->update([
                                    'status' => 'rejected',
                                ]);
                            });
                        })
                        ->successNotificationTitle('Selection rejetee'),
                    BulkAction::make('archiveSelected')
                        ->label('Archiver')
                        ->icon(Heroicon::OutlinedArchiveBoxXMark)
                        ->color('gray')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records): void {
                            $records->each(function (PedagogicalResource $record): void {
                                if ($record->status === 'archived') {
                                    return;
                                }

                                $record->update([
                                    'status' => 'archived',
                                ]);
                            });
                        })
                        ->successNotificationTitle('Selection archivee'),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function getVisibilityLabel(?string $state): string
    {
        return match ($state) {
            'teachers' => 'Etudiants inscrits au cours',
            'students' => 'Etudiants du departement',
            'public' => 'Tous',
            'private' => 'Prive (brouillon)',
            default => (string) $state,
        };
    }

    private static function getVisibilityColor(?string $state): string
    {
        return match ($state) {
            'private' => 'gray',
            'teachers' => 'warning',
            'students' => 'primary',
            'public' => 'success',
            default => 'gray',
        };
    }

    private static function getStatusLabel(?string $state): string
    {
        return match ($state) {
            'draft' => 'Brouillon',
            'pending' => 'En attente',
            'approved' => 'Approuve',
            'rejected' => 'Rejete',
            'archived' => 'Archive',
            default => (string) $state,
        };
    }

    private static function getStatusColor(?string $state): string
    {
        return match ($state) {
            'draft' => 'gray',
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            'archived' => 'gray',
            default => 'gray',
        };
    }
}
