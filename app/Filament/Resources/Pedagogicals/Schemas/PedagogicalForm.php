<?php

namespace App\Filament\Resources\Pedagogicals\Schemas;

use App\Enums\DepartmentEnum;
use App\Enums\LevelEnum;
use App\Enums\SpecializationEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PedagogicalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ressource')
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
                        TextInput::make('slug')
                            ->label('Slug')
                            ->helperText('Laissez vide si vous voulez le generer automatiquement.')
                            ->dehydrateStateUsing(fn (?string $state, Get $get): string => filled($state) ? (string) $state : Str::slug((string) $get('title')))
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('type')
                            ->label('Type')
                            ->options(self::typeOptions())
                            ->default('cours-magistral')
                            ->required(),
                        Select::make('uploaded_by_user_id')
                            ->label('Ajoute par')
                            ->relationship('uploader', 'email')
                            ->default(fn (): ?int => auth()->id())
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('category_id')
                            ->label('Categorie')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('language')
                            ->label('Langue')
                            ->options([
                                'fr' => 'Francais',
                                'en' => 'Anglais',
                            ]),
                        FileUpload::make('cover')
                            ->label('Illustration')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('pedagogical-resources/covers')
                            ->visibility('public')
                            ->openable()
                            ->downloadable(),
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),
                Section::make('Cadrage academique')
                    ->columns(2)
                    ->components([
                        TextInput::make('page_count')
                            ->label('Pages')
                            ->numeric()
                            ->minValue(1),
                        Select::make('department_code')
                            ->label('Departement')
                            ->options(collect(DepartmentEnum::cases())->mapWithKeys(fn (DepartmentEnum $department): array => [
                                $department->value => $department->value,
                            ])->all())
                            ->searchable(),
                        Select::make('specialization_code')
                            ->label('Specialisation')
                            ->options(collect(SpecializationEnum::cases())->mapWithKeys(fn (SpecializationEnum $specialization): array => [
                                $specialization->value => $specialization->value,
                            ])->all())
                            ->searchable(),
                        TextInput::make('course_name')
                            ->label('Cours')
                            ->maxLength(255),
                        TextInput::make('academic_year')
                            ->label('Annee academique')
                            ->placeholder('2025-2026')
                            ->maxLength(16),
                        Select::make('semester')
                            ->label('Semestre')
                            ->options([
                                'S1' => 'S1',
                                'S2' => 'S2',
                            ]),
                        Select::make('level')
                            ->label('Niveau')
                            ->options(collect(LevelEnum::cases())->mapWithKeys(fn (LevelEnum $level): array => [
                                $level->value => $level->value,
                            ])->all()),
                    ]),
                Section::make('Fichier principal')
                    ->columns(2)
                    ->components([
                        Select::make('file_format')
                            ->label('Format')
                            ->options(self::fileFormatOptions())
                            ->required(),
                        FileUpload::make('file_path')
                            ->label('Fichier principal')
                            ->required()
                            ->disk('public')
                            ->directory('pedagogical-resources/files')
                            ->storeFileNamesIn('original_filename')
                            ->rules(['mimes:pdf,epub,doc,docx,ppt,pptx,zip'])
                            ->afterStateUpdated(function (Set $set, mixed $state): void {
                                self::syncMainFileMetadata($set, $state);
                            })
                            ->downloadable()
                            ->openable()
                            ->previewable(false)
                            ->helperText('PDF, EPUB, DOC, DOCX, PPT, PPTX ou ZIP. Le nom du fichier apparait juste en dessous.'),
                        TextInput::make('original_filename')
                            ->label('Nom du fichier')
                            ->readOnly()
                            ->maxLength(255),
                        TextInput::make('mime_type')
                            ->label('MIME type')
                            ->readOnly()
                            ->maxLength(120),
                        TextInput::make('file_size_bytes')
                            ->label('Taille fichier')
                            ->readOnly()
                            ->numeric()
                            ->minValue(0),
                    ]),
                Section::make('Diffusion')
                    ->columns(2)
                    ->components([
                        Select::make('visibility')
                            ->label('Visibilite')
                            ->options(self::visibilityOptions())
                            ->default('private')
                            ->required(),
                        Select::make('status')
                            ->label('Statut')
                            ->options(self::statusOptions())
                            ->default('draft')
                            ->required(),
                        Toggle::make('is_downloadable')
                            ->label('Telechargeable')
                            ->default(true),
                        Toggle::make('is_readable_online')
                            ->label('Lecture en ligne')
                            ->default(true),
                        DateTimePicker::make('published_at')
                            ->label('Publie le'),
                    ]),
            ]);
    }

    public static function typeOptions(): array
    {
        return [
            'cours-magistral' => 'Cours magistral',
            'td' => 'TD',
            'tp' => 'TP',
            'annales' => 'Annales',
            'polycopie' => 'Polycopie',
        ];
    }

    public static function fileFormatOptions(): array
    {
        return [
            'pdf' => 'PDF',
            'epub' => 'EPUB',
            'doc' => 'DOC',
            'docx' => 'DOCX',
            'ppt' => 'PPT',
            'pptx' => 'PPTX',
            'zip' => 'ZIP',
        ];
    }

    public static function visibilityOptions(): array
    {
        return [
            'teachers' => 'Etudiants inscrits au cours',
            'students' => 'Etudiants du departement',
            'public' => 'Tous',
            'private' => 'Prive (brouillon)',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            'draft' => 'Brouillon',
            'pending' => 'En attente',
            'approved' => 'Approuve',
            'rejected' => 'Rejete',
            'archived' => 'Archive',
        ];
    }

    private static function syncMainFileMetadata(Set $set, mixed $state): void
    {
        if (! is_string($state) || $state === '') {
            return;
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($state)) {
            return;
        }

        $extension = strtolower((string) pathinfo($state, PATHINFO_EXTENSION));

        if (array_key_exists($extension, self::fileFormatOptions())) {
            $set('file_format', $extension);
        }

        $set('original_filename', basename($state));
        $set('mime_type', $disk->mimeType($state));
        $set('file_size_bytes', (int) $disk->size($state));
    }
}
