<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PedagogicalListItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pedagogical_resource_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pedagogicalResource(): BelongsTo
    {
        return $this->belongsTo(PedagogicalResource::class);
    }
}
