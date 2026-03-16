<?php

namespace App\Livewire;

use App\Models\PedagogicalResource;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TogglePedagogicalList extends Component
{
    public PedagogicalResource|int|string $resource;
    public bool $isInList = false;
    public bool $floating = true;

    public function mount(PedagogicalResource|int|string $resource, bool $floating = true): void
    {
        $this->resource = $resource instanceof PedagogicalResource ? $resource : PedagogicalResource::findOrFail((int) $resource);
        $this->floating = $floating;
        if (Auth::check()) {
            $this->isInList = Auth::user()
                ->pedagogicalListItems()
                ->where('pedagogical_resource_id', $this->resource->id)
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

        if ($this->isInList) {
            $user->pedagogicalListItems()->detach($this->resource->id);
            $this->isInList = false;
            $this->dispatch('notify', type: 'success', message: 'Retiré de votre liste pédagogique.');
        } else {
            $user->pedagogicalListItems()->syncWithoutDetaching([$this->resource->id]);
            $this->isInList = true;
            $this->dispatch('notify', type: 'success', message: 'Ajouté à votre liste pédagogique.');
        }
    }

    public function render()
    {
        return view('livewire.toggle-pedagogical-list');
    }
}
