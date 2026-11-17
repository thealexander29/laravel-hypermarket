<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Role\RoleEnum;
use App\Observers\UserObserver;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
#[ObservedBy(UserObserver::class)]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function getIsAdminAttribute(): bool
    {
        return $this->roles->contains('title', RoleEnum::ADMIN->value);
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'user_id', 'id')->whereNull('order_id');
    }

    public function getCartsTotalSumAttribute(): float
    {
        return $this->carts->sum('total_sum');
    }

    public function getCartsTotalWeightAttribute(): float
    {
        return $this->carts->sum('total_weight');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id', 'id')->orderByDesc('id');
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}
