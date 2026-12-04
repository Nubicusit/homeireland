<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Constants\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Chat;
use App\Models\Ads;
use App\Models\Property;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'code',
        'codew',
        'whatsapp',
        'verify_tocken',
        'is_admin',
        'status',
        'premium',
        'type_of_seller',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'verify_tocken',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin' => 'boolean',
    ];

    /**
     * RBAC Methods
     */
    public function isAdmin(): bool
    {
        return (bool) ($this->is_admin || $this->role === Role::ADMIN);
    }

    public function isAgent(): bool
    {
        return $this->role === Role::AGENT;
    }

    public function isSeller(): bool
    {
        return $this->role === Role::SELLER;
    }

    public function hasRole(string|array $roles): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $roles = is_array($roles) ? $roles : func_get_args();

        return in_array($this->role, $roles, true);
    }

    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    public function Chat()
    {
        return $this->hasOne(Chat::class);
    }

    public function Ads()
    {
        return $this->hasOne(Ads::class);
    }

    public function testimonial()
    {
        return $this->hasOne(Testimonial::class);
    }
    
    public function properties()
    {
        return $this->hasMany(Property::class, 'user_id');
    }

    public function automobiles()
    {
        return $this->hasMany(Automobiles::class, 'user_id');
    }
}
