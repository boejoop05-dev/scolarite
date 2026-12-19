<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'role', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Les enfants d'un parent
    public function eleves()
    {
        return $this->hasMany(Eleve::class, 'parent_id');
    }

    // Vérifie si l'utilisateur a l'un des rôles donnés : $user->hasRole('admin', 'directeur')
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }
}
