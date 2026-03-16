<?php

namespace App\Models;

use App\Jobs\SendBookAvailabilityAlerts;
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

    protected static function booted(): void
    {
        static::updated(function (PhysicalBook $physicalBook) {
            if (!$physicalBook->wasChanged('copies_available')) {
                return;
            }

            $originalCopies = (int) $physicalBook->getOriginal('copies_available');
            $currentCopies = (int) $physicalBook->copies_available;

            if ($originalCopies <= 0 && $currentCopies > 0) {
                SendBookAvailabilityAlerts::dispatch($physicalBook->id)->afterCommit();
            }
        });
    }
}
