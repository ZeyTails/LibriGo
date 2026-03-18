<?php

namespace App\Filament\Resources\BookReviews;

use App\Filament\Resources\BookReviews\Pages\CreateBookReview;
use App\Filament\Resources\BookReviews\Pages\EditBookReview;
use App\Filament\Resources\BookReviews\Pages\ListBookReviews;
use App\Filament\Resources\BookReviews\Pages\ViewBookReview;
use App\Filament\Resources\BookReviews\Schemas\BookReviewForm;
use App\Filament\Resources\BookReviews\Schemas\BookReviewInfolist;
use App\Filament\Resources\BookReviews\Tables\BookReviewsTable;
use App\Models\BookReview;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BookReviewResource extends Resource
{
    protected static ?string $model = BookReview::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static string|UnitEnum|null $navigationGroup = 'Communaute';

    protected static ?string $navigationLabel = 'Avis';

    protected static ?int $navigationSort = 10;

    protected static ?string $modelLabel = 'Avis';

    protected static ?string $pluralModelLabel = 'Avis';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return BookReviewForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BookReviewInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookReviewsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookReviews::route('/'),
            'create' => CreateBookReview::route('/create'),
            'view' => ViewBookReview::route('/{record}'),
            'edit' => EditBookReview::route('/{record}/edit'),
        ];
    }
}
