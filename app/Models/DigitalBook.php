<?php

namespace App\Models;

use App\Enums\LicenceEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DigitalBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'modern_publisher',
        'modern_publication_date',
        'file_format',
        'file_path',
        'original_filename',
        'file_size_mb',
        'licence',
    ];

    protected $casts = [
        'modern_publication_date' => 'date',
        'licence' => LicenceEnum::class,
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
