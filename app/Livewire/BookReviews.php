<?php

namespace App\Livewire;

use App\Models\Book;
use App\Models\BookReview;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class BookReviews extends Component
{
    use WithPagination;

    public Book $book;

    public $rating = 0;
    public $comment = '';

    protected $rules = [
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string',
    ];

    protected $messages = [
        'rating.required' => 'Veuillez mettre une note.',
        'rating.min' => 'Veuillez mettre une note.',
        'rating.integer' => 'Veuillez mettre une note.',
    ];

    public ?BookReview $userReview = null;

    protected $paginationTheme = 'tailwind';

    public function mount(Book $book): void
    {
        $this->book = $book->loadMissing(['reviews.user']);
        if (auth()->check()) {
            $this->userReview = $this->book->reviews()
                ->where('user_id', auth()->id())
                ->first();
            if ($this->userReview) {
                $this->rating = (int) $this->userReview->rating;
                $this->comment = (string) ($this->userReview->comment ?? '');
            }
        }
    }

    public function updating($field): void
    {
        if ($field === 'page') {
            // Preserve query string for page when using tabs
            $this->resetErrorBag();
        }
    }

    public function submit(): void
    {
        if (!auth()->check()) {
            $this->dispatch('notify', type: 'error', message: 'Connectez-vous pour publier un avis.');
            return;
        }

        // Nettoyer un éventuel commentaire vide (espaces uniquement)
        $this->comment = trim((string) $this->comment);

        $this->validate();

        $userId = auth()->id();

        DB::transaction(function () use ($userId) {
            $existing = BookReview::where('book_id', $this->book->id)
                ->where('user_id', $userId)
                ->first();

            if ($existing) {
                $delta = (int) $this->rating - (int) $existing->rating;
                $existing->fill([
                    'rating' => (int) $this->rating,
                    'comment' => $this->comment !== '' ? $this->comment : null,
                ])->save();
                if ($delta !== 0) {
                    $this->book->ratings_sum = (int) $this->book->ratings_sum + $delta;
                }
                $this->userReview = $existing;
            } else {
                $this->userReview = BookReview::create([
                    'book_id' => $this->book->id,
                    'user_id' => $userId,
                    'rating' => (int) $this->rating,
                    'comment' => $this->comment !== '' ? $this->comment : null,
                ]);
                $this->book->ratings_count = (int) $this->book->ratings_count + 1;
                $this->book->ratings_sum = (int) $this->book->ratings_sum + (int) $this->rating;
            }

            $this->book->avg_rating = $this->book->ratings_count > 0
                ? round($this->book->ratings_sum / max(1, $this->book->ratings_count), 2)
                : null;
            $this->book->save();
        });

        $this->resetPage();
        $this->dispatch('notify', type: 'success', message: 'Votre avis a été enregistré.');
        $this->book->refresh();
    }

    public function deleteReview(): void
    {
        if (!auth()->check()) return;

        DB::transaction(function () {
            $existing = BookReview::where('book_id', $this->book->id)
                ->where('user_id', auth()->id())
                ->first();
            if (!$existing) return;

            $old = (int) $existing->rating;
            $existing->delete();
            $this->userReview = null;

            $this->book->ratings_count = max(0, (int) $this->book->ratings_count - 1);
            $this->book->ratings_sum = max(0, (int) $this->book->ratings_sum - $old);
            $this->book->avg_rating = $this->book->ratings_count > 0
                ? round($this->book->ratings_sum / max(1, $this->book->ratings_count), 2)
                : null;
            $this->book->save();
        });

        $this->rating = 0;
        $this->comment = '';
        $this->resetPage();
        $this->dispatch('notify', type: 'success', message: 'Votre avis a été supprimé.');
        $this->book->refresh();
    }

    public function getDistribution(): array
    {
        $raw = $this->book->reviews()
            ->selectRaw('rating, COUNT(*) as cnt')
            ->groupBy('rating')
            ->pluck('cnt', 'rating');
        $dist = [1=>0,2=>0,3=>0,4=>0,5=>0];
        foreach ($dist as $k => $v) {
            $dist[$k] = (int) ($raw[$k] ?? 0);
        }
        return $dist;
    }

    public function render()
    {
        // Liste des commentaires: n'inclut que les avis avec un commentaire non vide
        $reviews = $this->book->reviews()
            ->whereNotNull('comment')
            ->whereRaw("TRIM(comment) <> ''")
            ->with('user')
            ->latest()
            ->paginate(6);
        $dist = $this->getDistribution();
        $maxDistribution = max(1, max($dist));
        return view('livewire.book-reviews', [
            'reviews' => $reviews,
            'distribution' => $dist,
            'maxDistribution' => $maxDistribution,
        ]);
    }
}
