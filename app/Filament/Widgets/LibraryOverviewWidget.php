<?php

namespace App\Filament\Widgets;

use App\Enums\LicenceEnum;
use App\Filament\Widgets\Concerns\HandlesWidgetQueries;
use App\Models\Book;
use App\Models\Category;
use App\Models\DigitalBook;
use App\Models\Genre;
use App\Models\PhysicalBook;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LibraryOverviewWidget extends StatsOverviewWidget
{
    use HandlesWidgetQueries;

    protected static ?int $sort = 1;

    protected ?string $heading = 'Catalogue';

    protected ?string $description = 'Etat du fonds et des editions';

    protected function getStats(): array
    {
        $metrics = $this->safely(function (): array {
            $books = Book::count();
            $physicalTitles = PhysicalBook::count();
            $availableCopies = (int) PhysicalBook::sum('copies_available');
            $digitalBooks = DigitalBook::count();
            $drmBooks = DigitalBook::where('licence', LicenceEnum::DRM->value)->count();
            $categories = Category::count();
            $genres = Genre::count();

            return compact(
                'books',
                'physicalTitles',
                'availableCopies',
                'digitalBooks',
                'drmBooks',
                'categories',
                'genres',
            );
        }, [
            'books' => 0,
            'physicalTitles' => 0,
            'availableCopies' => 0,
            'digitalBooks' => 0,
            'drmBooks' => 0,
            'categories' => 0,
            'genres' => 0,
        ]);

        $noDrmBooks = max(0, $metrics['digitalBooks'] - $metrics['drmBooks']);

        return [
            Stat::make('Livres', $this->formatNumber($metrics['books']))
                ->description($this->formatNumber($metrics['physicalTitles']) . ' physiques / ' . $this->formatNumber($metrics['digitalBooks']) . ' numeriques')
                ->icon(Heroicon::OutlinedBookOpen)
                ->color('primary'),
            Stat::make('Stock dispo', $this->formatNumber($metrics['availableCopies']))
                ->description($this->formatNumber($metrics['physicalTitles']) . ' titres physiques')
                ->icon(Heroicon::OutlinedArchiveBox)
                ->color('success'),
            Stat::make('Ebooks', $this->formatNumber($metrics['digitalBooks']))
                ->description($this->formatNumber($metrics['drmBooks']) . ' DRM / ' . $this->formatNumber($noDrmBooks) . ' libres')
                ->icon(Heroicon::OutlinedBookOpen)
                ->color('warning'),
            Stat::make('Taxonomie', $this->formatNumber($metrics['genres']))
                ->description($this->formatNumber($metrics['categories']) . ' categories')
                ->icon(Heroicon::OutlinedTag)
                ->color('gray'),
        ];
    }
}
