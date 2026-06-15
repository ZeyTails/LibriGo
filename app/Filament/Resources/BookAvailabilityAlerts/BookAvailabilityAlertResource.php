<?php

namespace App\Filament\Resources\BookAvailabilityAlerts;

use App\Filament\Resources\BookAvailabilityAlerts\Pages\CreateBookAvailabilityAlert;
use App\Filament\Resources\BookAvailabilityAlerts\Pages\EditBookAvailabilityAlert;
use App\Filament\Resources\BookAvailabilityAlerts\Pages\ListBookAvailabilityAlerts;
use App\Filament\Resources\BookAvailabilityAlerts\Pages\ViewBookAvailabilityAlert;
use App\Filament\Resources\BookAvailabilityAlerts\Schemas\BookAvailabilityAlertForm;
use App\Filament\Resources\BookAvailabilityAlerts\Schemas\BookAvailabilityAlertInfolist;
use App\Filament\Resources\BookAvailabilityAlerts\Tables\BookAvailabilityAlertsTable;
use App\Models\BookAvailabilityAlert;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BookAvailabilityAlertResource extends Resource
{
    protected static ?string $model = BookAvailabilityAlert::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBellAlert;

    protected static string|UnitEnum|null $navigationGroup = 'Prets & circulation';

    protected static ?string $navigationLabel = 'Alertes disponibilite';

    protected static ?int $navigationSort = 20;

    protected static ?string $modelLabel = 'Alerte disponibilite';

    protected static ?string $pluralModelLabel = 'Alertes disponibilite';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return BookAvailabilityAlertForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BookAvailabilityAlertInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookAvailabilityAlertsTable::configure($table);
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
            'index' => ListBookAvailabilityAlerts::route('/'),
            'create' => CreateBookAvailabilityAlert::route('/create'),
            'view' => ViewBookAvailabilityAlert::route('/{record}'),
            'edit' => EditBookAvailabilityAlert::route('/{record}/edit'),
        ];
    }
}
