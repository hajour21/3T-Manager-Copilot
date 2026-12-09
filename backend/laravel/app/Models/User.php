<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role', 'agency_id', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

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
            'role' => 'string',
            'agency_id' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function hasAgencyAccess(int $agencyId): bool
    {
        if ($this->role === UserRole::ADMIN->value) {
            return true;
        }

        return (int) $this->agency_id === $agencyId || $this->newQuery()->whereKey($this->getKey())->whereExists(function ($query) use ($agencyId): void {
            $query->selectRaw('1')->from('user_agencies')
                ->whereColumn('user_agencies.user_id', 'users.id')
                ->where('user_agencies.agency_id', $agencyId);
        })->exists();
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class, 'agency_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN->value;
    }

    public function isManager(): bool
    {
        return $this->role === UserRole::MANAGER->value;
    }
}
