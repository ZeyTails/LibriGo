<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Book;

class Accueil extends Component
{
    public function render()
    {
        $trending = Book::trending(6, 14);

        return view('livewire.accueil', [
                'trending' => $trending,
            ])
            ->layout('layouts.app');
    }
}
