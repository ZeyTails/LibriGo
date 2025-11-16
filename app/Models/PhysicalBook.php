<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhysicalBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id', 'weight_g', 'height_cm', 'width_cm', 'thickness_cm',
        'copies_total', 'copies_available',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}

