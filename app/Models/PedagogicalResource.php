<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PedagogicalResource extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'description',
        'cover',
        'language',
        'page_count',
        'uploaded_by_user_id',
        'category_id',
        'department_code',
        'specialization_code',
        'course_name',
        'academic_year',
        'semester',
        'level',
        'file_format',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size_bytes',
        'visibility',
        'status',
        'is_downloadable',
        'is_readable_online',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'page_count' => 'integer',
            'file_size_bytes' => 'integer',
            'is_downloadable' => 'boolean',
            'is_readable_online' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function attachments()
    {
        return $this->hasMany(PedagogicalResourceAttachment::class)->orderBy('display_order');
    }

    public function scopeAccessibleTo(Builder $query, ?User $user): Builder
    {
        if ($user?->isAdmin() || $user?->isModerator()) {
            return $query;
        }

        return $query->where(function (Builder $outerQuery) use ($user) {
            if ($user?->isTeacher()) {
                $outerQuery->where('uploaded_by_user_id', $user->id);
            }

            $outerQuery->orWhere(function (Builder $visibleQuery) use ($user) {
                $visibleQuery->where('status', 'approved')
                    ->where(function (Builder $audienceQuery) use ($user) {
                        $audienceQuery->where('visibility', 'public');

                        if ($user?->isStudent()) {
                            $major = $user->student?->major;
                            $level = $user->student?->level;

                            if ($major) {
                                $audienceQuery->orWhere(function (Builder $departmentQuery) use ($major) {
                                    $departmentQuery->where('visibility', 'students')
                                        ->where('department_code', $major);
                                })->orWhere(function (Builder $courseQuery) use ($major, $level) {
                                    $courseQuery->where('visibility', 'teachers')
                                        ->where('department_code', $major);

                                    if ($level) {
                                        $courseQuery->where('level', $level);
                                    } else {
                                        $courseQuery->whereRaw('1 = 0');
                                    }
                                });
                            }
                        }
                    });
            });
        });
    }

    public function isAccessibleTo(?User $user): bool
    {
        if ($user?->isAdmin() || $user?->isModerator()) {
            return true;
        }

        if ($user?->isTeacher() && $this->uploaded_by_user_id === $user->id) {
            return true;
        }

        if ($this->status !== 'approved') {
            return false;
        }

        if ($this->visibility === 'public') {
            return true;
        }

        if (! $user?->isStudent()) {
            return false;
        }

        $major = $user->student?->major;

        if (! $major || ! $this->department_code) {
            return false;
        }

        if ($this->visibility === 'students') {
            return $this->department_code === $major;
        }

        if ($this->visibility === 'teachers') {
            $level = $user->student?->level;

            return $this->department_code === $major
                && ! empty($this->level)
                && ! empty($level)
                && $this->level === $level;
        }

        return false;
    }

    /**
     * Users who have saved this resource to their pedagogical list.
     */
    public function inUsersLists()
    {
        return $this->belongsToMany(User::class, 'pedagogical_list_items')->withTimestamps();
    }
}
