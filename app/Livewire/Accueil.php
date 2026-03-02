<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Book;

class Accueil extends Component
{
    public function render()
    {
        $priorityReads = Book::query()
            ->with(['digital', 'genre'])
            ->orderByDesc('avg_rating')
            ->orderByDesc('ratings_count')
            ->latest('updated_at')
            ->limit(12)
            ->get();

        $trending = Book::trending(6, 14);

        return view('livewire.accueil', [
                'priorityReads' => $priorityReads,
                'trending' => $trending,
            ])
            ->layout('layouts.app');
    }
}
