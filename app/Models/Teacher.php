<?php

namespace App\Models;

use App\Enums\DepartmentEnum;
use App\Enums\SpecializationEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'departments',     // ex: ITER, GMPE
        'specializations', // ex: Fondamentaux d'analyse
        'matricule',
    ];

    protected $casts =[
            'departments' => 'array',
            'specializations' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
