<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'genre_group_id'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    public function group()
    {
        return $this->belongsTo(GenreGroup::class, 'genre_group_id');
    }
}
