<?php

namespace App\Filament\Resources\Pedagogicals;

use App\Filament\Resources\Pedagogicals\Pages\CreatePedagogical;
use App\Filament\Resources\Pedagogicals\Pages\EditPedagogical;
use App\Filament\Resources\Pedagogicals\Pages\ListPedagogicals;
use App\Filament\Resources\Pedagogicals\Pages\ViewPedagogical;
use App\Filament\Resources\Pedagogicals\RelationManagers\AttachmentsRelationManager;
use App\Filament\Resources\Pedagogicals\Schemas\PedagogicalForm;
use App\Filament\Resources\Pedagogicals\Schemas\PedagogicalInfolist;
use App\Filament\Resources\Pedagogicals\Tables\PedagogicalsTable;
use App\Models\PedagogicalResource as PedagogicalResourceModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PedagogicalResource extends Resource
{
    protected static ?string $model = PedagogicalResourceModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|UnitEnum|null $navigationGroup = 'Ressources pedagogiques';

    protected static ?string $navigationLabel = 'Ressources pedagogiques';

    protected static ?int $navigationSort = 10;

    protected static ?string $modelLabel = 'Ressource pedagogique';

    protected static ?string $pluralModelLabel = 'Ressources pedagogiques';

    protected static ?string $slug = 'pedagogical-resources';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return PedagogicalForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PedagogicalInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PedagogicalsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            AttachmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPedagogicals::route('/'),
            'create' => CreatePedagogical::route('/create'),
            'view' => ViewPedagogical::route('/{record}'),
            'edit' => EditPedagogical::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()->where('status', 'pending')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }
}
