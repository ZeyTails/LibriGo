<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PedagogicalResourceAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'pedagogical_resource_id',
        'file_path',
        'original_filename',
        'file_format',
        'mime_type',
        'file_size_bytes',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'file_size_bytes' => 'integer',
            'display_order' => 'integer',
        ];
    }

    public function resource()
    {
        return $this->belongsTo(PedagogicalResource::class, 'pedagogical_resource_id');
    }
}
