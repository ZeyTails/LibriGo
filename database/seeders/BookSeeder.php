<?php

namespace Database\Seeders;

use App\Enums\LicenceEnum;
use App\Models\Book;
use App\Models\Category;
use App\Models\DigitalBook;
use App\Models\Genre;
use App\Models\PhysicalBook;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    private const DATA_FILE = 'database/seeders/data/books.php';
    private const COVER_DIR = 'storage/app/public/books/covers';
    private const DIGITAL_DIR = 'storage/app/public/books/digital';
    /** @var array<string, int> */
    private array $categoryIds = [];

    /** @var array<string, int> */
    private array $genreIds = [];

    /** @var array<string, string> */
    private array $covers = [];

    /** @var array<string, string> */
    private array $digitals = [];

    /** @var array<string, bool> */
    private array $usedSlugs = [];

    /** @var array<string, bool> */
    private array $usedIsbns = [];

    public function run(): void
    {
        $dataPath = base_path(self::DATA_FILE);

        if (! File::exists($dataPath)) {
            $this->command?->warn('Fichier de donnees des livres introuvable, seeding par factory.');
            Book::factory((int) env('SEED_BOOKS', 200))->create();
            return;
        }

        $this->categoryIds = Category::query()->pluck('id', 'name')->all();
        $this->genreIds = Genre::query()->pluck('id', 'name')->all();
        $this->covers = $this->listFiles(base_path(self::COVER_DIR));
        $this->digitals = $this->listFiles(base_path(self::DIGITAL_DIR));

        Book::query()->delete();

        /** @var array<int, array<string, string>> $rows */
        $rows = require $dataPath;
        $created = 0;
        $digitalCount = 0;
        $physicalCount = 0;

        foreach ($rows as $index => $row) {
            $title = $this->cleanText((string) ($row['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $author = $this->cleanText((string) ($row['author'] ?? ''));
            $pageCount = $this->extractInteger((string) ($row['page_count'] ?? ''));
            $digitalFilename = $this->matchDigital($title, $author);
            $coverFilename = $this->matchCover($title, $author);
            $editionType = $digitalFilename ? 'Numerique' : 'Papier';
            $price = $this->randomizedPrice($title, $index);

            $book = Book::query()->create([
                'isbn' => $this->uniqueIsbn((string) ($row['isbn'] ?? ''), $index + 1),
                'cover' => $coverFilename ? 'books/covers/' . $coverFilename : null,
                'title' => $title,
                'slug' => $this->uniqueSlug($title, $index + 1),
                'subtitle' => $this->nullableText($row['subtitle'] ?? null),
                'short_description' => $this->nullableText($row['short_description'] ?? null),
                'long_description' => $this->nullableText($row['long_description'] ?? null),
                'language' => $this->normalizeLanguage((string) ($row['language'] ?? 'fr')),
                'category_id' => $this->categoryIds[$this->normalizeCategory((string) ($row['category'] ?? ''))] ?? reset($this->categoryIds),
                'genre_id' => $this->genreIds[$this->normalizeGenre((string) ($row['genre'] ?? ''))] ?? reset($this->genreIds),
                'tags' => [],
                'publisher' => $this->nullableText($row['publisher_modern'] ?? $row['publisher_original'] ?? null),
                'author' => $author !== '' ? Str::title(Str::lower($author)) : null,
                'publication_date' => $this->extractYearDate((string) ($row['publication_date'] ?? '')),
                'page_count' => $pageCount,
                'edition_type' => $editionType,
                'publication_city' => $this->extractCity((string) ($row['location'] ?? '')),
                'publication_country' => $this->extractCountry((string) ($row['location'] ?? '')),
                'price' => $price,
                'discount_price' => null,
                'ratings_count' => 0,
                'ratings_sum' => 0,
                'avg_rating' => null,
            ]);

            if ($digitalFilename) {
                $digitalPath = base_path(self::DIGITAL_DIR . '/' . $digitalFilename);

                DigitalBook::query()->create([
                    'book_id' => $book->id,
                    'modern_publisher' => $this->nullableText($row['publisher_modern'] ?? null),
                    'modern_publication_date' => $this->extractYearDate((string) ($row['digitization_date'] ?? '')),
                    'file_format' => $this->detectFileFormat($digitalFilename),
                    'file_path' => 'books/digital/' . $digitalFilename,
                    'original_filename' => $digitalFilename,
                    'file_size_mb' => File::exists($digitalPath)
                        ? max(1, (int) ceil((int) File::size($digitalPath) / 1048576))
                        : null,
                    'licence' => LicenceEnum::NoDRM,
                ]);
                $digitalCount++;
            } else {
                $physicalDefaults = $this->buildPhysicalDefaults($pageCount);

                PhysicalBook::query()->create([
                    'book_id' => $book->id,
                    'weight_g' => $physicalDefaults['weight_g'],
                    'height_cm' => $physicalDefaults['height_cm'],
                    'width_cm' => $physicalDefaults['width_cm'],
                    'thickness_cm' => $physicalDefaults['thickness_cm'],
                    'copies_total' => 3,
                    'copies_available' => 3,
                ]);
                $physicalCount++;
            }

            $created++;
        }

        $this->command?->info("Livres créés : {$created} ({$digitalCount} numériques, {$physicalCount} physiques).");
    }

    private function randomizedPrice(string $title, int $index): int
    {
        $hash = abs(crc32($title . '|' . $index));

        return 100 + (($hash % 21) * 10);
    }

    /**
     * @return array{weight_g:int,height_cm:float,width_cm:float,thickness_cm:float}
     */
    private function buildPhysicalDefaults(?int $pageCount): array
    {
        $pages = max(80, min($pageCount ?? 180, 1200));
        $thickness = round(max(1.1, min(5.5, 0.7 + ($pages / 220))), 2);
        $weight = (int) round(max(120, min(950, 90 + ($pages * 1.35))));

        return [
            'weight_g' => $weight,
            'height_cm' => 21.0,
            'width_cm' => 14.8,
            'thickness_cm' => $thickness,
        ];
    }

    /**
     * @return array<string, string>
     */
    private function listFiles(string $directory): array
    {
        if (! File::isDirectory($directory)) {
            return [];
        }

        $files = [];
        foreach (File::files($directory) as $file) {
            $files[$file->getFilename()] = $file->getFilename();
        }

        return $files;
    }

    private function matchDigital(string $title, string $author): ?string
    {
        return $this->bestMatch($title, $author, $this->digitals, 10.0);
    }

    private function matchCover(string $title, string $author): ?string
    {
        return $this->bestMatch($title, $author, $this->covers, 9.0);
    }

    /**
     * @param array<string, string> $files
     */
    private function bestMatch(string $title, string $author, array $files, float $minScore): ?string
    {
        if ($files === []) {
            return null;
        }

        $titleNorm = $this->normalizeString($title, true);
        $authorNorm = $this->normalizeString($author, true);
        $needle = trim($authorNorm . ' ' . $titleNorm);

        $bestFilename = null;
        $bestScore = 0.0;

        foreach ($files as $filename) {
            $base = $this->normalizeString(pathinfo($filename, PATHINFO_FILENAME), true);
            $score = 0.0;

            if ($titleNorm !== '' && str_contains($base, $titleNorm)) {
                $score += 8;
            } else {
                similar_text($titleNorm, $base, $titleSimilarity);
                $score += $titleSimilarity / 25;
            }

            if ($authorNorm !== '' && str_contains($base, $authorNorm)) {
                $score += 5;
            } else {
                similar_text($authorNorm, $base, $authorSimilarity);
                $score += $authorSimilarity / 50;
            }

            similar_text($needle, $base, $fullSimilarity);
            $score += $fullSimilarity / 35;

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestFilename = $filename;
            }
        }

        return $bestScore >= $minScore ? $bestFilename : null;
    }

    private function normalizeCategory(string $raw): string
    {
        $normalized = $this->normalizeString($raw, true);

        return match (true) {
            str_contains($normalized, 'sciences'),
            str_contains($normalized, 'technologie') => 'Sciences & Technologie',
            str_contains($normalized, 'histoire'),
            str_contains($normalized, 'civilisations') => 'Histoire & Civilisations',
            str_contains($normalized, 'culture'),
            str_contains($normalized, 'traditions') => 'Culture & Traditions africaines',
            str_contains($normalized, 'philosophie'),
            str_contains($normalized, 'religion') => 'Philosophie & Religion',
            str_contains($normalized, 'langues'),
            str_contains($normalized, 'communication') => 'Langues & Communication',
            str_contains($normalized, 'economie'),
            str_contains($normalized, 'societe') => 'Économie & Société',
            default => 'Littérature & Arts',
        };
    }

    private function normalizeGenre(string $raw): string
    {
        $normalized = $this->normalizeString($raw, true);

        return match (true) {
            str_contains($normalized, 'poesie') => 'Poésie',
            str_contains($normalized, 'theatre') => 'Théâtre',
            str_contains($normalized, 'bande dessinee') => 'Bande dessinée',
            str_contains($normalized, 'conte'),
            str_contains($normalized, 'fable'),
            str_contains($normalized, 'nouvelles'),
            str_contains($normalized, 'temoignages') => 'Conte / Fable',
            str_contains($normalized, 'autobiographique') => 'Roman autobiographique',
            str_contains($normalized, 'historique') => 'Roman',
            str_contains($normalized, 'essai') => 'Essai',
            default => 'Roman',
        };
    }

    private function normalizeLanguage(string $raw): string
    {
        $normalized = $this->normalizeString($raw, true);

        return match (true) {
            str_contains($normalized, 'anglais'),
            str_contains($normalized, 'anglaise'),
            $normalized === 'en' => 'en',
            default => 'fr',
        };
    }

    private function extractYearDate(string $raw): ?string
    {
        if (preg_match('/(1[89]\d{2}|20\d{2})/', $raw, $matches) !== 1) {
            return null;
        }

        return $matches[1] . '-01-01';
    }

    private function extractInteger(string $raw): ?int
    {
        if (preg_match('/(\d+)/', $raw, $matches) !== 1) {
            return null;
        }

        return (int) $matches[1];
    }

    private function extractCity(string $raw): ?string
    {
        return $this->parsePublicationLocation($raw)['city'];
    }

    private function extractCountry(string $raw): ?string
    {
        return $this->parsePublicationLocation($raw)['country'];
    }

    /**
     * @return array{city:?string,country:?string}
     */
    private function parsePublicationLocation(string $raw): array
    {
        $value = $this->cleanText($raw);
        if ($value === '') {
            return ['city' => null, 'country' => null];
        }

        $slashParts = preg_split('/\s*\/\s*/', $value) ?: [];
        $slashParts = array_values(array_filter(array_map(fn (string $part) => $this->cleanText($part), $slashParts)));

        if ($slashParts !== []) {
            $first = $slashParts[0] ?? '';
            $rest = array_slice($slashParts, 1);

            if ($rest === []) {
                return ['city' => null, 'country' => $this->nullableText($first)];
            }

            if ($this->looksLikeCountryOrRegion($first)) {
                return [
                    'city' => null,
                    'country' => $this->nullableText(implode(' / ', $slashParts)),
                ];
            }

            return [
                'city' => $this->nullableText($first),
                'country' => $this->nullableText(implode(' / ', $rest)),
            ];
        }

        $country = preg_replace('/\s*[–—-]\s*/u', ' / ', $value) ?? $value;

        return [
            'city' => null,
            'country' => $this->nullableText($country),
        ];
    }

    private function looksLikeCountryOrRegion(string $value): bool
    {
        $normalized = $this->normalizeString($value, true);

        if ($normalized === '') {
            return false;
        }

        $knownPlaces = [
            'afrique',
            'afrique de l ouest',
            'arctique',
            'cameroun',
            'congo',
            'cote d ivoire',
            'europe',
            'etats unis',
            'france',
            'ghana',
            'haiti',
            'londres',
            'mali',
            'new york',
            'nigeria',
            'paris',
            'rdc',
            'royaume uni',
            'rwanda',
            'senegal',
            'soudan',
            'zimbabwe',
        ];

        return in_array($normalized, $knownPlaces, true)
            || str_contains($normalized, 'afrique')
            || str_contains($normalized, 'europe')
            || str_contains($normalized, 'etats unis')
            || str_contains($normalized, 'royaume uni');
    }

    private function detectFileFormat(string $filename): string
    {
        $extension = strtolower((string) pathinfo($filename, PATHINFO_EXTENSION));
        return in_array($extension, ['pdf', 'epub', 'cbr'], true) ? $extension : 'pdf';
    }

    private function uniqueSlug(string $title, int $index): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'livre-' . $index;
        }

        $slug = $base;
        $suffix = 2;

        while (isset($this->usedSlugs[$slug])) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        $this->usedSlugs[$slug] = true;
        return $slug;
    }

    private function uniqueIsbn(string $raw, int $index): string
    {
        $isbn = preg_replace('/[^0-9Xx]/', '', $raw) ?: '';
        if ($isbn === '') {
            $isbn = '978000000' . str_pad((string) $index, 4, '0', STR_PAD_LEFT);
        }

        $isbn = strtoupper($isbn);
        $suffix = 2;
        $candidate = $isbn;

        while (isset($this->usedIsbns[$candidate])) {
            $candidate = $isbn . $suffix;
            $suffix++;
        }

        $this->usedIsbns[$candidate] = true;
        return $candidate;
    }

    private function nullableText(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = $this->cleanText($value);
        if ($value === '' || Str::lower($value) === 'aucun' || Str::lower($value) === 'non precise' || Str::lower($value) === 'non precisee') {
            return null;
        }

        return $value;
    }

    private function cleanText(string $value): string
    {
        $value = str_replace("\u{00A0}", ' ', $value);
        $value = preg_replace('/[[:space:]]+/u', ' ', trim($value)) ?? trim($value);
        return trim($value);
    }

    private function normalizeString(string $value, bool $ascii = false): string
    {
        $value = $this->cleanText($value);
        if ($ascii) {
            $value = Str::ascii($value);
        }

        return Str::of($value)
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/u', ' ')
            ->trim()
            ->toString();
    }
}
