<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BookInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations generales')
                    ->components([
                        ImageEntry::make('cover')
                            ->label('Couverture')
                            ->disk('public')
                            ->height(220),
                        TextEntry::make('title')
                            ->label('Titre'),
                        TextEntry::make('subtitle')
                            ->label('Sous-titre'),
                        TextEntry::make('isbn')
                            ->label('ISBN'),
                        TextEntry::make('slug')
                            ->label('Slug'),
                        TextEntry::make('author')
                            ->label('Auteur'),
                        TextEntry::make('publisher')
                            ->label('Editeur'),
                        TextEntry::make('category.name')
                            ->label('Categorie'),
                        TextEntry::make('genre.name')
                            ->label('Genre'),
                        TextEntry::make('edition_type')
                            ->label('Edition')
                            ->badge(),
                        TextEntry::make('language')
                            ->label('Langue'),
                        TextEntry::make('publication_date')
                            ->label('Publication')
                            ->date(),
                        TextEntry::make('page_count')
                            ->label('Pages'),
                        TextEntry::make('price')
                            ->label('Prix')
                            ->numeric(),
                        TextEntry::make('discount_price')
                            ->label('Prix reduit')
                            ->numeric(),
                        TextEntry::make('short_description')
                            ->label('Description courte'),
                        TextEntry::make('long_description')
                            ->label('Description complete'),
                    ]),
                Section::make('Edition physique')
                    ->components([
                        TextEntry::make('physical.weight_g')
                            ->label('Poids (g)'),
                        TextEntry::make('physical.height_cm')
                            ->label('Hauteur (cm)'),
                        TextEntry::make('physical.width_cm')
                            ->label('Largeur (cm)'),
                        TextEntry::make('physical.thickness_cm')
                            ->label('Epaisseur (cm)'),
                        TextEntry::make('physical.copies_total')
                            ->label('Copies totales'),
                        TextEntry::make('physical.copies_available')
                            ->label('Copies disponibles'),
                    ]),
                Section::make('Edition numerique')
                    ->components([
                        TextEntry::make('digital.modern_publisher')
                            ->label('Editeur moderne'),
                        TextEntry::make('digital.modern_publication_date')
                            ->label('Publication moderne')
                            ->date(),
                        TextEntry::make('digital.file_format')
                            ->label('Format')
                            ->badge(),
                        IconEntry::make('digital.file_path')
                            ->label('Fichier numerique')
                            ->boolean(),
                        TextEntry::make('digital.original_filename')
                            ->label('Nom original')
                            ->placeholder('Aucun fichier numerique'),
                        TextEntry::make('digital.file_size_mb')
                            ->label('Taille (MB)'),
                        TextEntry::make('digital.licence')
                            ->label('Licence')
                            ->badge(),
                    ]),
            ]);
    }
}
