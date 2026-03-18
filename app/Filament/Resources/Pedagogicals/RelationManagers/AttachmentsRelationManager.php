<?php

namespace App\Filament\Resources\Pedagogicals\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class AttachmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'attachments';

    protected static ?string $title = 'Pieces jointes';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('original_filename')
                    ->label('Nom original')
                    ->readOnly()
                    ->maxLength(255),
                FileUpload::make('file_path')
                    ->label('Fichier')
                    ->required()
                    ->disk('public')
                    ->directory('pedagogical-resources/attachments')
                    ->storeFileNamesIn('original_filename')
                    ->rules(['mimes:pdf,epub,doc,docx,xls,xlsx,ppt,pptx,zip,jpg,jpeg,png,webp,txt,csv'])
                    ->afterStateUpdated(function (Set $set, mixed $state): void {
                        self::syncAttachmentMetadata($set, $state);
                    })
                    ->downloadable()
                    ->openable()
                    ->previewable(false),
                TextInput::make('file_format')
                    ->label('Format')
                    ->readOnly()
                    ->maxLength(16),
                TextInput::make('mime_type')
                    ->label('MIME type')
                    ->readOnly()
                    ->maxLength(120),
                TextInput::make('file_size_bytes')
                    ->label('Taille fichier')
                    ->readOnly()
                    ->numeric()
                    ->minValue(0),
                TextInput::make('display_order')
                    ->label('Ordre')
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('original_filename')
                    ->label('Nom original'),
                TextEntry::make('file_path')
                    ->label('Chemin fichier'),
                TextEntry::make('file_format')
                    ->label('Format')
                    ->badge(),
                TextEntry::make('mime_type')
                    ->label('MIME type'),
                TextEntry::make('file_size_bytes')
                    ->label('Taille')
                    ->numeric(),
                TextEntry::make('display_order')
                    ->label('Ordre'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('original_filename')
            ->columns([
                TextColumn::make('original_filename')
                    ->label('Nom original')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('file_format')
                    ->label('Format')
                    ->badge(),
                TextColumn::make('file_size_bytes')
                    ->label('Taille')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('display_order')
                    ->label('Ordre')
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function syncAttachmentMetadata(Set $set, mixed $state): void
    {
        if (! is_string($state) || $state === '') {
            return;
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($state)) {
            return;
        }

        $set('file_format', strtolower((string) pathinfo($state, PATHINFO_EXTENSION)));
        $set('mime_type', $disk->mimeType($state));
        $set('file_size_bytes', (int) $disk->size($state));
    }
}
