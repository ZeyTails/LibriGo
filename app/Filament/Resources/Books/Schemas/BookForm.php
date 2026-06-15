<?php

namespace App\Filament\Resources\Books\Schemas;

use App\Enums\LicenceEnum;
use App\Models\DigitalBook;
use App\Models\GenreGroup;
use App\Models\PhysicalBook;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Fiche livre')
                    ->columns(2)
                    ->components([
                        TextInput::make('title')
                            ->label('Titre')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state): void {
                                if (($get('slug') ?? '') !== Str::slug((string) $old) && filled($get('slug'))) {
                                    return;
                                }

                                $set('slug', Str::slug((string) $state));
                            })
                            ->maxLength(255),
                        TextInput::make('subtitle')
                            ->label('Sous-titre')
                            ->maxLength(255),
                        TextInput::make('isbn')
                            ->label('ISBN')
                            ->placeholder('978...')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->placeholder('titre-du-livre')
                            ->helperText('Laissez vide si vous voulez le generer automatiquement.')
                            ->dehydrateStateUsing(fn (?string $state, Get $get): string => filled($state) ? (string) $state : Str::slug((string) $get('title')))
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        FileUpload::make('cover')
                            ->label('Couverture')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('books/covers')
                            ->visibility('public')
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),
                Section::make('Catalogue')
                    ->columns(2)
                    ->components([
                        TextInput::make('author')
                            ->label('Auteur')
                            ->maxLength(255),
                        TextInput::make('publisher')
                            ->label('Editeur')
                            ->maxLength(255),
                        Select::make('category_id')
                            ->label('Categorie')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Nom')
                                    ->required()
                                    ->maxLength(255),
                            ])
                            ->required(),
                        Select::make('genre_id')
                            ->label('Genre')
                            ->relationship('genre', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Nom')
                                    ->required()
                                    ->maxLength(255),
                                Select::make('genre_group_id')
                                    ->label('Groupe de genres')
                                    ->options(fn (): array => GenreGroup::query()->orderBy('position')->pluck('name', 'id')->all())
                                    ->searchable(),
                            ])
                            ->required(),
                        Select::make('edition_type')
                            ->label('Type d edition')
                            ->options([
                                'Papier' => 'Papier',
                                'Numerique' => 'Numerique',
                            ])
                            ->default('Papier')
                            ->live()
                            ->required(),
                        TextInput::make('language')
                            ->label('Langue')
                            ->default('fr')
                            ->maxLength(32),
                        DatePicker::make('publication_date')
                            ->label('Date de publication'),
                        TextInput::make('page_count')
                            ->label('Nombre de pages')
                            ->numeric()
                            ->minValue(1),
                    ]),
                Section::make('Tarification')
                    ->columns(2)
                    ->components([
                        TextInput::make('price')
                            ->label('Prix')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('discount_price')
                            ->label('Prix reduit')
                            ->numeric()
                            ->minValue(0),
                    ]),
                Section::make('Descriptions')
                    ->columns(1)
                    ->components([
                        Textarea::make('short_description')
                            ->label('Description courte')
                            ->rows(3),
                        Textarea::make('long_description')
                            ->label('Description complete')
                            ->rows(6),
                    ]),
                Section::make('Edition physique')
                    ->relationship('physical', fn (Get $get): bool => $get('edition_type') === 'Papier', PhysicalBook::class)
                    ->hidden(fn (Get $get): bool => $get('edition_type') !== 'Papier')
                    ->columns(2)
                    ->components([
                        TextInput::make('weight_g')
                            ->label('Poids (g)')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('height_cm')
                            ->label('Hauteur (cm)')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('width_cm')
                            ->label('Largeur (cm)')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('thickness_cm')
                            ->label('Epaisseur (cm)')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('copies_total')
                            ->label('Copies totales')
                            ->numeric()
                            ->default(1)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state): void {
                                if ((string) ($get('copies_available') ?? '') !== (string) $old) {
                                    return;
                                }

                                $set('copies_available', $state);
                            })
                            ->minValue(0),
                        TextInput::make('copies_available')
                            ->label('Copies disponibles')
                            ->numeric()
                            ->default(1)
                            ->helperText('Ajustez si certaines copies sont deja sorties.')
                            ->minValue(0),
                    ]),
                Section::make('Edition numerique')
                    ->relationship('digital', fn (Get $get): bool => $get('edition_type') === 'Numerique', DigitalBook::class)
                    ->hidden(fn (Get $get): bool => $get('edition_type') !== 'Numerique')
                    ->columns(2)
                    ->components([
                        TextInput::make('modern_publisher')
                            ->label('Editeur moderne')
                            ->maxLength(255),
                        DatePicker::make('modern_publication_date')
                            ->label('Publication moderne'),
                        Select::make('file_format')
                            ->label('Format')
                            ->options([
                                'pdf' => 'PDF',
                                'epub' => 'EPUB',
                                'cbr' => 'CBR',
                            ])
                            ->default('pdf')
                            ->required(),
                        FileUpload::make('file_path')
                            ->label('Fichier numerique')
                            ->disk('public')
                            ->directory('books/digital')
                            ->storeFileNamesIn('original_filename')
                            ->rules(['mimes:pdf,epub,cbr'])
                            ->afterStateUpdated(function (Set $set, mixed $state): void {
                                self::syncDigitalFileMetadata($set, $state);
                            })
                            ->downloadable()
                            ->openable()
                            ->previewable(false)
                            ->helperText('Formats acceptes: PDF, EPUB, CBR. Le nom du fichier apparait juste en dessous.'),
                        TextInput::make('original_filename')
                            ->label('Nom du fichier')
                            ->readOnly()
                            ->maxLength(255),
                        TextInput::make('file_size_mb')
                            ->label('Taille (MB)')
                            ->readOnly()
                            ->numeric()
                            ->minValue(0),
                        Select::make('licence')
                            ->label('Licence')
                            ->options([
                                LicenceEnum::DRM->value => LicenceEnum::DRM->value,
                                LicenceEnum::NoDRM->value => LicenceEnum::NoDRM->value,
                            ])
                            ->default(LicenceEnum::NoDRM->value)
                            ->required(),
                    ]),
            ]);
    }

    private static function syncDigitalFileMetadata(Set $set, mixed $state): void
    {
        if (! is_string($state) || $state === '') {
            return;
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($state)) {
            return;
        }

        $bytes = (int) $disk->size($state);
        $extension = strtolower((string) pathinfo($state, PATHINFO_EXTENSION));

        if (in_array($extension, ['pdf', 'epub', 'cbr'], true)) {
            $set('file_format', $extension);
        }

        $set('original_filename', basename($state));
        $set('file_size_mb', $bytes > 0 ? max(1, (int) ceil($bytes / 1048576)) : 0);
    }
}
