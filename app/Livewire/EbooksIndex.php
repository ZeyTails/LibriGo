<?php

namespace App\Livewire;

use App\Models\Book;
use App\Models\OrderItem;
use App\Models\PedagogicalResource;
use App\Models\ReadingProgress;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class EbooksIndex extends Component
{
    use WithPagination;

    public string $tab = 'ebooks';
    public string $search = '';
    public string $sort = 'latest';

    protected $paginationTheme = 'tailwind';

    protected $queryString = [
        'tab' => ['except' => 'ebooks'],
        'search' => ['except' => ''],
        'sort' => ['except' => 'latest'],
    ];

    public function mount(): void
    {
        if (! in_array($this->tab, ['ebooks', 'favoris', 'pedagogique', 'ma-liste-pedagogique'], true)) {
            $this->tab = 'ebooks';
        }

        if (! in_array($this->sort, ['latest', 'oldest', 'title'], true)) {
            $this->sort = 'latest';
        }

    }

    public function setTab(string $tab): void
    {
        if (! in_array($tab, ['ebooks', 'favoris', 'pedagogique', 'ma-liste-pedagogique'], true)) {
            $tab = 'ebooks';
        }

        $this->tab = $tab;
        $this->resetAllPages();
    }

    public function updatedTab(string $value): void
    {
        if (! in_array($value, ['ebooks', 'favoris', 'pedagogique', 'ma-liste-pedagogique'], true)) {
            $this->tab = 'ebooks';
        }

        $this->resetAllPages();
    }

    public function updatedSearch(): void
    {
        $this->resetPage('ebook_page');
    }

    public function updatedSort(string $value): void
    {
        if (! in_array($value, ['latest', 'oldest', 'title'], true)) {
            $this->sort = 'latest';
        }

        $this->resetPage('ebook_page');
    }

    public function deletePedagogicalResource(int $resourceId): void
    {
        $user = Auth::user();
        abort_unless($user?->isTeacher(), 403);

        $resource = PedagogicalResource::query()
            ->where('uploaded_by_user_id', $user->id)
            ->findOrFail($resourceId);

        if ($resource->file_path) {
            Storage::disk('public')->delete($resource->file_path);
        }

        foreach ($resource->attachments as $attachment) {
            if ($attachment->file_path) {
                Storage::disk('public')->delete($attachment->file_path);
            }
        }

        $resource->delete();

        session()->flash('pedagogicalSupportSuccess', 'Le support pédagogique a été supprimé.');
        $this->resetPage('support_page');
    }

    private function resetAllPages(): void
    {
        $this->resetPage();
        $this->resetPage('ebook_page');
        $this->resetPage('favorite_page');
        $this->resetPage('support_page');
        $this->resetPage('my_pedagogical_list_page');
    }

    public function render()
    {
        $user = Auth::user();
        $userId = $user?->id;

        $ownedBookIds = OrderItem::query()
            ->where('type', 'digital')
            ->whereHas('order', fn ($query) => $query->where('user_id', $userId))
            ->pluck('book_id')
            ->filter()
            ->unique()
            ->values();

        $ownedLookup = array_fill_keys($ownedBookIds->all(), true);

        $allReadingProgress = ReadingProgress::query()
            ->with(['book.digital', 'book.category'])
            ->where('user_id', $userId)
            ->whereHas('book.digital')
            ->where(function ($query) {
                $query
                    ->whereNotNull('last_read_at')
                    ->orWhereNotNull('started_at')
                    ->orWhere(function ($subQuery) {
                        $subQuery
                            ->whereNotNull('current_page')
                            ->orWhereNotNull('percentage');
                    });
            })
            ->orderByRaw('COALESCE(last_read_at, updated_at, created_at) DESC')
            ->get()
            ->map(fn (ReadingProgress $progress) => $this->mapReadingProgress($progress));

        $readingProgress = $allReadingProgress->take(4)->values();

        $ebooks = OrderItem::query()
            ->where('type', 'digital')
            ->whereHas('order', fn ($query) => $query->where('user_id', $userId))
            ->with(['book.digital', 'book.category'])
            ->when($this->search !== '', function ($query) {
                $term = '%' . $this->search . '%';

                $query->where(function ($subQuery) use ($term) {
                    $subQuery
                        ->where('title', 'like', $term)
                        ->orWhere('author', 'like', $term)
                        ->orWhereHas('book', function ($bookQuery) use ($term) {
                            $bookQuery
                                ->where('title', 'like', $term)
                                ->orWhere('author', 'like', $term)
                                ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', $term));
                        });
                });
            })
            ->when($this->sort === 'oldest', fn ($query) => $query->orderBy('created_at'))
            ->when($this->sort === 'title', fn ($query) => $query->orderBy('title')->orderBy('created_at', 'desc'))
            ->when($this->sort === 'latest', fn ($query) => $query->orderByDesc('created_at'))
            ->paginate(10, ['*'], 'ebook_page')
            ->through(fn (OrderItem $item) => $this->mapOwnedEbook($item));

        $favorites = $user->favoriteBooks()
            ->whereHas('digital')
            ->with(['digital', 'category'])
            ->orderByDesc('favorite_books.created_at')
            ->paginate(12, ['books.*'], 'favorite_page')
            ->through(fn (Book $book) => $this->mapFavoriteBook($book, $ownedLookup));

        $pedagogicalResources = $user?->isTeacher()
            ? PedagogicalResource::query()
                ->with(['category', 'uploader'])
                ->where('uploaded_by_user_id', $userId)
                ->latest()
                ->paginate(10, ['*'], 'support_page')
                ->through(fn (PedagogicalResource $resource) => $this->mapPedagogicalResource($resource))
            : collect();

        $myPedagogicalList = $user
            ? $user->pedagogicalListItems()
                ->with(['category', 'uploader'])
                ->latest('pedagogical_list_items.created_at')
                ->paginate(12, ['pedagogical_resources.*'], 'my_pedagogical_list_page')
                ->through(fn (PedagogicalResource $resource) => $this->mapMyPedagogicalList($resource))
            : collect();

        return view('ebooks.index', [
            'tab' => $this->tab,
            'isTeacher' => (bool) $user?->isTeacher(),
            'allReadingProgress' => $allReadingProgress,
            'readingProgress' => $readingProgress,
            'ebooks' => $ebooks,
            'favorites' => $favorites,
            'pedagogicalResources' => $pedagogicalResources,
            'myPedagogicalList' => $myPedagogicalList,
        ])->layout('layouts.app', [
            'showNavigation' => false,
            'showFooter' => false,
            'fullWidthHeader' => true,
        ]);
    }

    private function mapReadingProgress(ReadingProgress $progress): array
    {
        $book = $progress->book;
        $pageCount = max((int) ($progress->page_count ?: $book?->page_count ?: 0), 0);
        $currentPage = max((int) ($progress->current_page ?? 0), 0);
        $percentage = (float) ($progress->percentage ?? 0);

        if ($percentage <= 0 && $pageCount > 0) {
            $percentage = round(min(100, ($currentPage / max($pageCount, 1)) * 100));
        }

        return [
            'id' => $book?->id,
            'title' => $book?->title ?? '—',
            'author' => $book?->author ?? '',
            'year' => optional($book?->publication_date)->format('Y') ?? '—',
            'category' => $book?->category?->name ?? 'Non classé',
            'description' => $book?->short_description ?: $book?->long_description ?: 'Reprenez votre lecture là où vous vous êtes arrêté.',
            'cover' => $book?->cover,
            'rating' => (float) ($book?->avg_rating ?? 0),
            'progress' => (int) round(min(100, max(0, $percentage))),
            'pages_remaining' => max($pageCount - $currentPage, 0),
        ];
    }

    private function mapOwnedEbook(OrderItem $item): array
    {
        $book = $item->book;
        $digital = $book?->digital;

        return [
            'id' => $item->id,
            'book_id' => $item->book_id,
            'book_slug' => $book?->slug ?? Str::slug($item->title ?? ''),
            'title' => $item->title ?? $book?->title ?? '—',
            'author' => $item->author ?? $book?->author ?? '',
            'year' => optional($book?->publication_date)->format('Y') ?? ($item->year ?? '—'),
            'category' => $book?->category?->name ?? 'Roman',
            'cover' => $item->cover ?? $book?->cover,
            'rating' => (float) ($book?->avg_rating ?? 0),
            'price' => (float) ($item->line_total ?? 0),
            'is_subscription' => (float) ($item->line_total ?? 0) <= 0,
            'can_read' => $book && $digital && ! empty($digital->file_path),
        ];
    }

    private function mapFavoriteBook(Book $book, array $ownedLookup): array
    {
        $digital = $book->digital;

        return [
            'book_id' => $book->id,
            'book_slug' => $book->slug ?? Str::slug($book->title ?? ''),
            'title' => $book->title ?? '—',
            'author' => $book->author ?? '',
            'year' => optional($book->publication_date)->format('Y') ?? '—',
            'category' => $book->category?->name ?? 'Roman',
            'cover' => $book->cover,
            'rating' => (float) ($book->avg_rating ?? 0),
            'price' => (float) $book->effective_price,
            'can_read' => isset($ownedLookup[$book->id]) && $digital && ! empty($digital->file_path),
        ];
    }

    private function mapPedagogicalResource(PedagogicalResource $resource): array
    {
        return [
            'id' => $resource->id,
            'code' => '#SP' . str_pad((string) $resource->id, 3, '0', STR_PAD_LEFT),
            'title' => $resource->title,
            'description' => $resource->description,
            'type' => str_replace('-', ' ', $resource->type),
            'author' => $resource->uploader?->name ?? 'Enseignant',
            'category' => $resource->category?->name,
            'department' => $resource->department_code ?: 'Non renseignée',
            'visibility' => match ($resource->visibility) {
                'public' => 'Public',
                'students' => 'Département',
                'teachers' => 'Inscrits au cours',
                default => 'Privé',
            },
            'status' => match ($resource->status) {
                'approved' => 'Publié',
                'pending' => 'En attente',
                'rejected' => 'Rejeté',
                'archived' => 'Archivé',
                default => 'Brouillon',
            },
            'status_tone' => match ($resource->status) {
                'approved' => 'emerald',
                'pending' => 'amber',
                'rejected' => 'rose',
                'archived' => 'slate',
                default => 'slate',
            },
            'format' => strtoupper((string) $resource->file_format),
            'pages' => $resource->page_count,
            'file_url' => $resource->file_path ? asset('storage/' . $resource->file_path) : null,
            'filename' => $resource->original_filename,
            'created_at' => $resource->created_at,
            'updated_at' => $resource->updated_at,
        ];
    }

    private function mapMyPedagogicalList(PedagogicalResource $resource): array
    {
        return [
            'id' => $resource->id,
            'slug' => $resource->slug,
            'title' => $resource->title,
            'description' => $resource->description,
            'type' => str_replace('-', ' ', $resource->type),
            'author' => $resource->uploader?->full_name ?? 'Enseignant',
            'category' => $resource->category?->name,
            'department' => $resource->department_code,
            'level' => $resource->level,
            'semester' => $resource->semester,
            'format' => strtoupper((string) $resource->file_format),
            'pages' => $resource->page_count,
            'is_downloadable' => $resource->is_downloadable,
            'is_readable_online' => $resource->is_readable_online,
            'file_url' => $resource->file_path ? asset('storage/' . $resource->file_path) : null,
            'added_at' => $resource->pivot?->created_at,
        ];
    }
}
