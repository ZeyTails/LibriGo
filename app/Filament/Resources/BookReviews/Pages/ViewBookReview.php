<?php

namespace App\Filament\Resources\BookReviews\Pages;

use App\Filament\Resources\BookReviews\BookReviewResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBookReview extends ViewRecord
{
    protected static string $resource = BookReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
