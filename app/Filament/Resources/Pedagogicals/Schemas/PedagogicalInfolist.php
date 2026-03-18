<?php

namespace App\Filament\Resources\Pedagogicals\Schemas;

use App\Filament\Resources\Pedagogicals\Schemas\PedagogicalForm;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PedagogicalInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('cover')
                    ->label('Visuel')
                    ->disk('public')
                    ->height(220),
                TextEntry::make('title')
                    ->label('Titre'),
                TextEntry::make('slug')
                    ->label('Slug'),
                TextEntry::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => PedagogicalForm::typeOptions()[$state ?? ''] ?? (string) $state),
                TextEntry::make('uploader.full_name')
                    ->label('Ajoute par'),
                TextEntry::make('category.name')
                    ->label('Categorie'),
                TextEntry::make('department_code')
                    ->label('Departement'),
                TextEntry::make('specialization_code')
                    ->label('Specialisation'),
                TextEntry::make('course_name')
                    ->label('Cours'),
                TextEntry::make('level')
                    ->label('Niveau'),
                TextEntry::make('file_format')
                    ->label('Format')
                    ->badge(),
                TextEntry::make('original_filename')
                    ->label('Fichier')
                    ->placeholder('Aucun fichier principal'),
                IconEntry::make('file_path')
                    ->label('Fichier present')
                    ->boolean(),
                TextEntry::make('visibility')
                    ->label('Visibilite')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => PedagogicalForm::visibilityOptions()[$state ?? ''] ?? (string) $state),
                TextEntry::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => PedagogicalForm::statusOptions()[$state ?? ''] ?? (string) $state),
                IconEntry::make('is_downloadable')
                    ->label('Telechargeable')
                    ->boolean(),
                IconEntry::make('is_readable_online')
                    ->label('Lecture en ligne')
                    ->boolean(),
                TextEntry::make('published_at')
                    ->label('Publie le')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }
}
