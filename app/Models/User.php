<?php

namespace App\Models;

use Filament\Models\Contracts\HasName;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser, HasName, MustVerifyEmail // Active la vérification par email
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'username',
        'email',
        'phone',
        'bio',
        'password',
        'registered_at',
        'last_login',
        'status',
        'gender',
        'avatar',
        'banner',
        'favorites',
        'subscriptions',
        'role',
        // OAuth
        'provider',
        'provider_id',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'registered_at' => 'datetime',
            'last_login' => 'datetime',
            'favorites' => 'array',
            'subscriptions' => 'array',
        ];
    }


//Les relations

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    /**
     * Accessor for full name
     */
    public function getFullNameAttribute()
    {
        return ucfirst($this->first_name) . ' ' . ucfirst($this->last_name);
    }

    public function getFilamentName(): string
    {
        $fullName = trim((string) $this->full_name);

        if ($fullName !== '') {
            return $fullName;
        }

        return (string) ($this->username ?: $this->email);
    }

    /**
     * Role check helpers
     */
    public function isStudent(): bool
    {
        return $this->role === 'Student';
    }

    public function isTeacher(): bool
    {
        return $this->role === 'Teacher';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    public function isModerator(): bool
    {
        return $this->role === 'Moderator';
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin'
            && $this->isAdmin()
            && $this->hasVerifiedEmail();
    }

    public function reviews()
    {
        return $this->hasMany(\App\Models\BookReview::class);
    }

    /**
     * Books that the user has marked as favorite.
     */
    public function favoriteBooks()
    {
        return $this->belongsToMany(Book::class, 'favorite_books')->withTimestamps();
    }

    public function availabilityAlerts()
    {
        return $this->hasMany(BookAvailabilityAlert::class);
    }

    public function pedagogicalResources()
    {
        return $this->hasMany(PedagogicalResource::class, 'uploaded_by_user_id');
    }

    public function loanRenewalRequests()
    {
        return $this->hasMany(LoanRenewalRequest::class);
    }

    public function reviewedLoanRenewalRequests()
    {
        return $this->hasMany(LoanRenewalRequest::class, 'reviewed_by_user_id');
    }

    /**
     * Pedagogical resources that the user has saved to their list.
     */
    public function pedagogicalListItems()
    {
        return $this->belongsToMany(PedagogicalResource::class, 'pedagogical_list_items')->withTimestamps();
    }
}
