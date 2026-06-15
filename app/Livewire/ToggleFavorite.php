<?php

namespace App\Livewire;

use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class ToggleFavorite extends Component
{
    public Book|int|string $book;
    public bool $isFav = false;
    public bool $floating = true;

    public function mount(Book|int|string $book, bool $floating = true): void
    {
        $this->book = $book instanceof Book ? $book : Book::findOrFail((int) $book);
        $this->floating = $floating;
        if (Auth::check()) {
            $this->isFav = Auth::user()
                ->favoriteBooks()
                ->where('book_id', $this->book->id)
                ->exists();
        }
    }

    public function toggle(): void
    {
        if (!Auth::check()) {
            // Guests handled in the Blade (popover). Do nothing here.
            return;
        }

        $user = Auth::user();

        if ($this->isFav) {
            $user->favoriteBooks()->detach($this->book->id);
            $this->isFav = false;
            $this->dispatch('notify', type: 'success', message: 'Retiré des favoris.');
        } else {
            $user->favoriteBooks()->syncWithoutDetaching([$this->book->id]);
            $this->isFav = true;
            $this->dispatch('notify', type: 'success', message: 'Ajouté aux favoris.');
        }
    }

    public function render()
    {
        return view('livewire.toggle-favorite');
    }
}
