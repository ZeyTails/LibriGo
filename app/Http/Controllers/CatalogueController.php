<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\GenreGroup;
use App\Models\PedagogicalResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $contentType = $this->resolveContentType((string) $request->query('content_type', 'books'));
        $view = $request->query('view', 'list');

        $perPageParam = $request->query('per_page', $view === 'grid' ? 12 : 10);
        $perPage = (string) $perPageParam === 'all' ? 1000 : (int) $perPageParam;
        if ($perPage <= 0) {
            $perPage = 12;
        }

        if ($contentType === 'pedagogical') {
            return $this->pedagogicalIndex($request, $user, $contentType, $view, $perPageParam, $perPage);
        }

        $query = Book::query()
            ->with(['category', 'genre', 'digital'])
            ->withCount('favoritedBy')
            ->leftJoin('digital_books as db', 'db.book_id', '=', 'books.id')
            ->select('books.*');

        $effectivePriceExpr = "CASE WHEN db.licence = 'NoDRM' THEN 0 ELSE COALESCE(books.discount_price, books.price) END";

        if ($q = trim((string) $request->query('q', ''))) {
            $normalizedBinding = $this->normalizeLikeBinding($q);
            $query->where(function ($qBuilder) use ($normalizedBinding) {
                $exprTitle = $this->sqlNormalizeExpression('title');
                $exprAuthor = $this->sqlNormalizeExpression('author');
                $exprSubtitle = $this->sqlNormalizeExpression('subtitle');
                $qBuilder->whereRaw("{$exprTitle} LIKE ?", [$normalizedBinding])
                    ->orWhereRaw("{$exprAuthor} LIKE ?", [$normalizedBinding])
                    ->orWhereRaw("{$exprSubtitle} LIKE ?", [$normalizedBinding]);
            });
        }

        $category = array_values(array_filter((array) $request->query('category', []), fn ($value) => $value !== '' && $value !== null));
        if ($category !== []) {
            $query->whereIn('category_id', $category);
        }

        $genre = array_values(array_filter((array) $request->query('genre', []), fn ($value) => $value !== '' && $value !== null));
        if ($genre !== []) {
            $query->whereIn('genre_id', $genre);
        }

        $authorParam = $request->query('author');
        if (is_array($authorParam)) {
            $authors = array_values(array_filter(array_map('trim', $authorParam), fn ($value) => $value !== ''));
            if ($authors !== []) {
                $exprAuthor = $this->sqlNormalizeExpression('author');
                $query->where(function ($sub) use ($authors, $exprAuthor) {
                    foreach ($authors as $author) {
                        $sub->orWhereRaw("{$exprAuthor} LIKE ?", [$this->normalizeLikeBinding($author)]);
                    }
                });
            }
        } elseif ($author = trim((string) $authorParam)) {
            $exprAuthor = $this->sqlNormalizeExpression('author');
            $query->whereRaw("{$exprAuthor} LIKE ?", [$this->normalizeLikeBinding($author)]);
        }

        if ($lang = $request->query('language')) {
            $query->where('language', $lang);
        }

        $formatParam = $request->query('format');
        if (is_array($formatParam)) {
            $formats = array_values(array_filter(array_map('trim', $formatParam), fn ($value) => $value !== ''));
            if ($formats !== []) {
                $query->whereIn('edition_type', $formats);
            }
        } elseif ($formatParam) {
            $query->where('edition_type', $formatParam);
        }

        $tags = (array) $request->query('tags', []);
        foreach ($tags as $tag) {
            if ($tag !== '') {
                $query->whereJsonContains('tags', $tag);
            }
        }

        if ($min = (int) $request->query('price_min', 0)) {
            $query->whereRaw("{$effectivePriceExpr} >= ?", [$min]);
        }

        if (($maxRaw = $request->query('price_max')) !== null && $maxRaw !== '') {
            $max = (int) $maxRaw;
            $query->whereRaw("{$effectivePriceExpr} <= ?", [$max]);
        }

        if ((int) $request->query('promo', 0) === 1) {
            $query->whereNotNull('discount_price')
                ->whereColumn('discount_price', '<', 'price');
        }

        if ($year = $request->query('year')) {
            $query->whereYear('publication_date', $year);
        }

        switch ($request->query('sort')) {
            case 'title_asc':
                $query->orderBy('title');
                break;
            case 'title_desc':
                $query->orderByDesc('title');
                break;
            case 'author_asc':
                $query->orderBy('author');
                break;
            case 'recent':
                $query->orderByDesc('publication_date');
                break;
            case 'price_asc':
                $query->orderByRaw("{$effectivePriceExpr} asc");
                break;
            case 'price_desc':
                $query->orderByRaw("{$effectivePriceExpr} desc");
                break;
            case 'popular':
                $query->orderByDesc('favorited_by_count');
                break;
            case 'rating_desc':
            case 'rating':
                $query->orderByDesc('avg_rating')->orderByDesc('ratings_count');
                break;
            default:
                $query->latest('id');
        }

        $books = $query->paginate($perPage)->withQueryString();

        $priceMinGlobal = (int) (Book::leftJoin('digital_books as db', 'db.book_id', '=', 'books.id')
            ->selectRaw("MIN({$effectivePriceExpr}) as p")
            ->value('p') ?? 0);
        $priceMaxGlobal = (int) (Book::leftJoin('digital_books as db', 'db.book_id', '=', 'books.id')
            ->selectRaw("MAX({$effectivePriceExpr}) as p")
            ->value('p') ?? 0);

        $filters = [
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'genreGroups' => GenreGroup::with(['genres' => function ($query) {
                $query->orderBy('name');
            }])->orderBy('position')->orderBy('name')->get(['id', 'name']),
            'languages' => Book::whereNotNull('language')->select('language')->distinct()->orderBy('language')->pluck('language'),
            'years' => Book::whereNotNull('publication_date')->selectRaw('YEAR(publication_date) as year')->distinct()->orderByDesc('year')->pluck('year'),
        ];

        return view('catalogue', [
            'books' => $books,
            'pedagogicalResources' => null,
            'catalogueItems' => $books,
            'filters' => $filters,
            'view' => $view,
            'perPageParam' => $perPageParam,
            'priceMinGlobal' => $priceMinGlobal,
            'priceMaxGlobal' => $priceMaxGlobal,
            'contentType' => $contentType,
            'pedagogicalTypeOptions' => $this->pedagogicalTypeOptions(),
        ]);
    }

    public function authorsAutocomplete(Request $request)
    {
        if (! ($request->ajax() || $request->wantsJson() || $request->expectsJson())) {
            abort(404);
        }

        $contentType = $this->resolveContentType((string) $request->query('content_type', 'books'));
        $q = trim((string) $request->query('q', ''));

        if ($contentType === 'pedagogical') {
            $tokens = $this->searchTokens($q);

            $authors = User::query()
                ->whereHas('pedagogicalResources', function (Builder $query) use ($request) {
                    $query->accessibleTo($request->user());
                })
                ->when($tokens !== [], function (Builder $query) use ($tokens) {
                    $this->applyPedagogicalAuthorFilters($query, $tokens);
                })
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->limit(25)
                ->get(['id', 'first_name', 'last_name', 'username', 'email'])
                ->map(fn (User $user) => $this->pedagogicalAuthorName($user))
                ->filter()
                ->unique()
                ->take(10)
                ->values();

            return response()->json($authors);
        }

        $authorsQuery = Book::whereNotNull('author')->select('author')->distinct();
        if ($q !== '') {
            $authorsQuery->where('author', 'like', "%{$q}%");
        }

        return response()->json($authorsQuery->orderBy('author')->limit(10)->pluck('author'));
    }

    private function pedagogicalIndex(
        Request $request,
        ?User $user,
        string $contentType,
        string $view,
        mixed $perPageParam,
        int $perPage
    ) {
        $query = PedagogicalResource::query()
            ->with(['category', 'uploader'])
            ->accessibleTo($user);

        if ($q = trim((string) $request->query('q', ''))) {
            $normalizedBinding = $this->normalizeLikeBinding($q);
            $tokens = $this->searchTokens($q);

            $query->where(function (Builder $qBuilder) use ($normalizedBinding, $tokens) {
                $exprTitle = $this->sqlNormalizeExpression('title');
                $exprDescription = $this->sqlNormalizeExpression('description');
                $exprFilename = $this->sqlNormalizeExpression('original_filename');

                $qBuilder->whereRaw("{$exprTitle} LIKE ?", [$normalizedBinding])
                    ->orWhereRaw("{$exprDescription} LIKE ?", [$normalizedBinding])
                    ->orWhereRaw("{$exprFilename} LIKE ?", [$normalizedBinding])
                    ->orWhereHas('uploader', function (Builder $userQuery) use ($tokens) {
                        $this->applyPedagogicalAuthorFilters($userQuery, $tokens);
                    });
            });
        }

        $category = array_values(array_filter((array) $request->query('category', []), fn ($value) => $value !== '' && $value !== null));
        if ($category !== []) {
            $query->whereIn('category_id', $category);
        }

        $authorParam = $request->query('author');
        if (is_array($authorParam)) {
            $authors = array_values(array_filter(array_map('trim', $authorParam), fn ($value) => $value !== ''));
            if ($authors !== []) {
                $query->where(function (Builder $outerQuery) use ($authors) {
                    foreach ($authors as $author) {
                        $tokens = $this->searchTokens($author);
                        if ($tokens === []) {
                            continue;
                        }

                        $outerQuery->orWhereHas('uploader', function (Builder $userQuery) use ($tokens) {
                            $this->applyPedagogicalAuthorFilters($userQuery, $tokens);
                        });
                    }
                });
            }
        } elseif ($author = trim((string) $authorParam)) {
            $tokens = $this->searchTokens($author);
            if ($tokens !== []) {
                $query->whereHas('uploader', function (Builder $userQuery) use ($tokens) {
                    $this->applyPedagogicalAuthorFilters($userQuery, $tokens);
                });
            }
        }

        $documentTypes = array_values(array_filter((array) $request->query('document_type', []), fn ($value) => $value !== '' && $value !== null));
        if ($documentTypes !== []) {
            $query->whereIn('type', $documentTypes);
        }

        if ($lang = $request->query('language')) {
            $query->where('language', $lang);
        }

        if ($year = $request->query('year')) {
            $query->where(function (Builder $yearQuery) use ($year) {
                $yearQuery->whereYear('published_at', $year)
                    ->orWhere(function (Builder $fallbackQuery) use ($year) {
                        $fallbackQuery->whereNull('published_at')
                            ->whereYear('created_at', $year);
                    });
            });
        }

        switch ($request->query('sort')) {
            case 'title_asc':
                $query->orderBy('title');
                break;
            case 'title_desc':
                $query->orderByDesc('title');
                break;
            case 'author_asc':
                $query->leftJoin('users as pedagogical_uploader', 'pedagogical_uploader.id', '=', 'pedagogical_resources.uploaded_by_user_id')
                    ->select('pedagogical_resources.*')
                    ->orderBy('pedagogical_uploader.last_name')
                    ->orderBy('pedagogical_uploader.first_name');
                break;
            case 'recent':
            case 'price_asc':
            case 'price_desc':
            case 'popular':
            case 'rating_desc':
            case 'rating':
                $query->orderByDesc('published_at')->orderByDesc('created_at');
                break;
            default:
                $query->latest('pedagogical_resources.id');
        }

        $pedagogicalResources = $query->paginate($perPage)->withQueryString();

        $filters = [
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'genreGroups' => collect(),
            'languages' => PedagogicalResource::query()
                ->accessibleTo($user)
                ->whereNotNull('language')
                ->select('language')
                ->distinct()
                ->orderBy('language')
                ->pluck('language'),
            'years' => PedagogicalResource::query()
                ->accessibleTo($user)
                ->selectRaw('DISTINCT YEAR(COALESCE(published_at, created_at)) as year')
                ->whereNotNull('created_at')
                ->orderByDesc('year')
                ->pluck('year')
                ->filter(),
        ];

        return view('catalogue', [
            'books' => null,
            'pedagogicalResources' => $pedagogicalResources,
            'catalogueItems' => $pedagogicalResources,
            'filters' => $filters,
            'view' => $view,
            'perPageParam' => $perPageParam,
            'priceMinGlobal' => 0,
            'priceMaxGlobal' => 0,
            'contentType' => $contentType,
            'pedagogicalTypeOptions' => $this->pedagogicalTypeOptions(),
        ]);
    }

    private function applyPedagogicalAuthorFilters(Builder $query, array $tokens): void
    {
        foreach ($tokens as $token) {
            $binding = $this->normalizeLikeBinding($token);
            $exprFirstName = $this->sqlNormalizeExpression('first_name');
            $exprLastName = $this->sqlNormalizeExpression('last_name');
            $exprUsername = $this->sqlNormalizeExpression('username');
            $exprEmail = $this->sqlNormalizeExpression('email');

            $query->where(function (Builder $tokenQuery) use ($binding, $exprFirstName, $exprLastName, $exprUsername, $exprEmail) {
                $tokenQuery->whereRaw("{$exprFirstName} LIKE ?", [$binding])
                    ->orWhereRaw("{$exprLastName} LIKE ?", [$binding])
                    ->orWhereRaw("{$exprUsername} LIKE ?", [$binding])
                    ->orWhereRaw("{$exprEmail} LIKE ?", [$binding]);
            });
        }
    }

    private function pedagogicalTypeOptions(): array
    {
        return [
            'cours-magistral' => 'Cours magistral',
            'td' => 'TD',
            'tp' => 'TP',
            'annales' => 'Annales',
            'polycopie' => 'Polycopié',
        ];
    }

    private function pedagogicalAuthorName(?User $user): string
    {
        $fullName = trim((string) ($user?->full_name ?? ''));

        if ($fullName !== '') {
            return $fullName;
        }

        return trim((string) ($user?->username ?: $user?->email ?: 'Professeur'));
    }

    private function resolveContentType(string $contentType): string
    {
        return in_array($contentType, ['books', 'pedagogical'], true) ? $contentType : 'books';
    }

    private function searchTokens(string $value): array
    {
        return array_values(array_filter(preg_split('/\s+/', trim($value)) ?: [], fn ($token) => $token !== ''));
    }

    private function sqlNormalizeExpression(string $column): string
    {
        return "LOWER(REPLACE(REPLACE(REPLACE(REPLACE({$column}, '’', ''), 'ʼ', ''), '\'' , ''), '`', ''))";
    }

    private function normalizeLikeBinding(string $value): string
    {
        $normalized = mb_strtolower($value);
        $normalized = str_replace(["’", "ʼ", "'", "`"], '', $normalized);

        return "%{$normalized}%";
    }
}
