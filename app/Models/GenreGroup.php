<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GenreGroup extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'position'];

    public function genres()
    {
        return $this->hasMany(Genre::class);
    }
}

