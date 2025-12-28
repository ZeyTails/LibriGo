<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Genre;
use App\Models\GenreGroup;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $view = $request->query('view', 'list'); // 'list' or 'grid'

        $perPageParam = $request->query('per_page', $view === 'grid' ? 12 : 10);
        $perPage = (string) $perPageParam === 'all' ? 1000 : (int) $perPageParam;
        if ($perPage <= 0) {
            $perPage = 12;
        }

        // Join with digital_books to treat NoDRM as free in filters/sorts
        $query = Book::query()
            ->with(['category', 'genre', 'digital'])
            ->withCount('favoritedBy') // for popularity sort
            ->leftJoin('digital_books as db', 'db.book_id', '=', 'books.id')
            ->select('books.*');

        // SQL expression for effective price: NoDRM => 0 else discount/price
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

        // Multi-value filters supported (category[], genre[])
        $category = array_values(array_filter((array) $request->query('category', []), fn ($v) => $v !== '' && $v !== null));
        if (!empty($category)) {
            $query->whereIn('category_id', $category);
        }
        $genre = array_values(array_filter((array) $request->query('genre', []), fn ($v) => $v !== '' && $v !== null));
        if (!empty($genre)) {
            $query->whereIn('genre_id', $genre);
        }

        // Auteur: accepte soit une chaîne (recherche floue), soit un tableau (sélections exactes)
        $authorParam = $request->query('author');
        if (is_array($authorParam)) {
            $authors = array_values(array_filter(array_map('trim', $authorParam), fn ($v) => $v !== ''));
            if (!empty($authors)) {
                $exprAuthor = $this->sqlNormalizeExpression('author');
                $query->where(function ($sub) use ($authors, $exprAuthor) {
                    foreach ($authors as $a) {
                        $sub->orWhereRaw("{$exprAuthor} LIKE ?", [$this->normalizeLikeBinding($a)]);
                    }
                });
            }
        } else {
            if ($author = trim((string) $authorParam)) {
                $exprAuthor = $this->sqlNormalizeExpression('author');
                $query->whereRaw("{$exprAuthor} LIKE ?", [$this->normalizeLikeBinding($author)]);
            }
        }
        if ($lang = $request->query('language')) {
            $query->where('language', $lang);
        }
        // Papier/Ebook: accepte valeur unique ou multiple (format[])
        $formatParam = $request->query('format');
        if (is_array($formatParam)) {
            $formats = array_values(array_filter(array_map('trim', $formatParam), fn ($v) => $v !== ''));
            if (!empty($formats)) {
                $query->whereIn('edition_type', $formats);
            }
        } elseif ($formatParam) {
            $query->where('edition_type', $formatParam);
        }
        // Tags (plusieurs)
        $tags = (array) $request->query('tags', []);
        foreach ($tags as $t) {
            if ($t !== '') {
                $query->whereJsonContains('tags', $t);
            }
        }
        if ($min = (int) $request->query('price_min', 0)) {
            $query->whereRaw("{$effectivePriceExpr} >= ?", [$min]);
        }
        if (($maxRaw = $request->query('price_max')) !== null && $maxRaw !== '') {
            $max = (int) $maxRaw;
            $query->whereRaw("{$effectivePriceExpr} <= ?", [$max]);
        }
        // Promo only (discount price strictly lower than base price)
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

        // Bornes globales de prix (sur l'ensemble du catalogue)
        $priceMinGlobal = (int) (Book::leftJoin('digital_books as db', 'db.book_id', '=', 'books.id')
            ->selectRaw("MIN({$effectivePriceExpr}) as p")
            ->value('p') ?? 0);
        $priceMaxGlobal = (int) (Book::leftJoin('digital_books as db', 'db.book_id', '=', 'books.id')
            ->selectRaw("MAX({$effectivePriceExpr}) as p")
            ->value('p') ?? 0);

        $filters = [
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'genreGroups' => GenreGroup::with(['genres' => function ($q) { $q->orderBy('name'); }])
                ->orderBy('position')
                ->orderBy('name')
                ->get(['id','name']),
            'languages' => Book::whereNotNull('language')->select('language')->distinct()->orderBy('language')->pluck('language'),
            'years' => Book::whereNotNull('publication_date')->selectRaw('YEAR(publication_date) as year')->distinct()->orderByDesc('year')->pluck('year'),
        ];

        return view('catalogue', [
            'books' => $books,
            'filters' => $filters,
            'view' => $view,
            'perPageParam' => $perPageParam,
            'priceMinGlobal' => $priceMinGlobal,
            'priceMaxGlobal' => $priceMaxGlobal,
        ]);
    }

    public function authorsAutocomplete(Request $request)
    {
        // Empêcher l'accès direct via le navigateur et n'autoriser que les requêtes AJAX/API
        if (!($request->ajax() || $request->wantsJson() || $request->expectsJson())) {
            abort(404);
        }

        $q = trim((string) $request->query('q', ''));
        $authorsQuery = Book::whereNotNull('author')->select('author')->distinct();
        if ($q !== '') {
            $authorsQuery->where('author', 'like', "%{$q}%");
        }
        $authors = $authorsQuery->orderBy('author')->limit(10)->pluck('author');
        return response()->json($authors);
    }

    // Helpers
    private function sqlNormalizeExpression(string $column): string
    {
        return "LOWER(REPLACE(REPLACE(REPLACE(REPLACE({$column}, '’', ''), 'ʼ', ''), '\'' , ''), '`', ''))";
    }

    private function normalizeLikeBinding(string $value): string
    {
        $v = mb_strtolower($value);
        $v = str_replace(["’", "ʼ", "'", "`"], '', $v);
        return "%{$v}%";
    }
}
