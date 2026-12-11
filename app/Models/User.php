<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

#[Fillable(['name', 'status', 'role', 'company_id', 'department_id', 'email', 'password', 'created_by', 'updated_by'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, SoftDeletes, Notifiable, TwoFactorAuthenticatable;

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
        ];
    }

    // The login and logout we treat in Listener because we use Fortify and need be changed there and we do not want that
    // The others records like create, edit we use the UserActionsObserver
    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }

    public function isSystem(): bool
    {
        return $this->id === 2;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    public function isAgent(): bool
    {
        return $this->role === 'Agent';
    }

    public function isUser(): bool
    {
        return $this->role === 'User';
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id())->withTrashed();
    }

    public function scopeAgent($query)
    {
        return $query->where('role', 'Agent');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'Inactive');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id')->withTrashed();
    }

    public function department()
    {
        return $this->belongsTo(Department::class)->withTrashed();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function onlineStatus()
    {
        return $this->hasOne(UserOnlineStatus::class);
    }
}
