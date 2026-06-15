<?php

namespace App\Filament\Resources\LoanRenewalRequests;

use App\Filament\Resources\LoanRenewalRequests\Pages\EditLoanRenewalRequest;
use App\Filament\Resources\LoanRenewalRequests\Pages\ListLoanRenewalRequests;
use App\Filament\Resources\LoanRenewalRequests\Pages\ViewLoanRenewalRequest;
use App\Filament\Resources\LoanRenewalRequests\Schemas\LoanRenewalRequestForm;
use App\Filament\Resources\LoanRenewalRequests\Schemas\LoanRenewalRequestInfolist;
use App\Filament\Resources\LoanRenewalRequests\Tables\LoanRenewalRequestsTable;
use App\Models\LoanRenewalRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LoanRenewalRequestResource extends Resource
{
    protected static ?string $model = LoanRenewalRequest::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedArrowPathRoundedSquare;

    protected static string | UnitEnum | null $navigationGroup = 'Prets & circulation';

    protected static ?string $navigationLabel = 'Prolongations';

    protected static ?int $navigationSort = 20;

    protected static ?string $modelLabel = 'Demande de prolongation';

    protected static ?string $pluralModelLabel = 'Demandes de prolongation';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return LoanRenewalRequestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LoanRenewalRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LoanRenewalRequestsTable::configure($table);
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
            'index' => ListLoanRenewalRequests::route('/'),
            'view' => ViewLoanRenewalRequest::route('/{record}'),
            'edit' => EditLoanRenewalRequest::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()->pending()->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string | array | null
    {
        return 'warning';
    }
}
