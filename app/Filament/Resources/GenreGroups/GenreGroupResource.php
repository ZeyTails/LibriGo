<?php

namespace App\Filament\Resources\GenreGroups;

use App\Filament\Resources\GenreGroups\Pages\CreateGenreGroup;
use App\Filament\Resources\GenreGroups\Pages\EditGenreGroup;
use App\Filament\Resources\GenreGroups\Pages\ListGenreGroups;
use App\Filament\Resources\GenreGroups\Pages\ViewGenreGroup;
use App\Filament\Resources\GenreGroups\Schemas\GenreGroupForm;
use App\Filament\Resources\GenreGroups\Schemas\GenreGroupInfolist;
use App\Filament\Resources\GenreGroups\Tables\GenreGroupsTable;
use App\Models\GenreGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GenreGroupResource extends Resource
{
    protected static ?string $model = GenreGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Catalogue editorial';

    protected static ?string $navigationLabel = 'Groupes de genres';

    protected static ?int $navigationSort = 40;

    protected static ?string $modelLabel = 'Groupe de genres';

    protected static ?string $pluralModelLabel = 'Groupes de genres';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return GenreGroupForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return GenreGroupInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GenreGroupsTable::configure($table);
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
            'index' => ListGenreGroups::route('/'),
            'create' => CreateGenreGroup::route('/create'),
            'view' => ViewGenreGroup::route('/{record}'),
            'edit' => EditGenreGroup::route('/{record}/edit'),
        ];
    }
}
