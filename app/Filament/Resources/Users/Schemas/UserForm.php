<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identite')
                    ->columns(2)
                    ->components([
                        TextInput::make('first_name')
                            ->label('Prenom')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('last_name')
                            ->label('Nom')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('username')
                            ->label('Nom d utilisateur')
                            ->placeholder('prenom.nom')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('Telephone')
                            ->tel()
                            ->maxLength(255),
                        Select::make('gender')
                            ->label('Genre')
                            ->options([
                                'Male' => 'Homme',
                                'Female' => 'Femme',
                            ]),
                        Textarea::make('bio')
                            ->label('Bio')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
                Section::make('Media')
                    ->columns(2)
                    ->components([
                        FileUpload::make('avatar')
                            ->label('Photo de profil')
                            ->avatar()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('profiles/avatars')
                            ->visibility('public'),
                        FileUpload::make('banner')
                            ->label('Banniere')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('profiles/banners')
                            ->visibility('public')
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),
                Section::make('Acces')
                    ->columns(2)
                    ->components([
                        Select::make('role')
                            ->label('Role')
                            ->options([
                                'Student' => 'Etudiant',
                                'Teacher' => 'Enseignant',
                                'Moderator' => 'Moderateur',
                                'Admin' => 'Admin',
                            ])
                            ->default('Student')
                            ->required(),
                        Select::make('status')
                            ->label('Statut')
                            ->options([
                                'online' => 'En ligne',
                                'offline' => 'Hors ligne',
                                'banned' => 'Bloque',
                            ])
                            ->default('offline')
                            ->required(),
                        DateTimePicker::make('email_verified_at')
                            ->label('Email verifie le')
                            ->helperText('Necessaire pour un acces admin Filament.')
                            ->seconds(false),
                        TextInput::make('password')
                            ->label('Mot de passe')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->helperText('Laissez vide en modification pour conserver le mot de passe actuel.')
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn ($state): bool => filled($state)),
                    ]),
            ]);
    }
}
