<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'phone', 'password', 'email', 'country','role'])]
#[Hidden(['password', 'remember_token',])]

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

    public function shipowner(){return $this->hasOne(Shipowner::class);}
    public function agency(){return $this->hasOne(Agency::class);}
    public function tenantMemberships(){return $this->hasMany(TenantMembership::class);}

    public function crew()
    {
        return $this->hasOne(Crew::class);
    }

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'user_roles'
        );
    }

    public function hasRole($role)
    {
        return $this->roles()
            ->where('slug', $role)
            ->where('status', true)
            ->exists();
    }

    public function hasPermission($permission)
    {
        return $this->roles()
            ->where('roles.status', true)
            ->whereHas('permissions', function ($query) use ($permission) {
                $query->where('permissions.slug', $permission);
            })
            ->exists();
    }
}
