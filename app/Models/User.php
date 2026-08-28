<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Helper methods untuk cek role
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOperatorBarang(): bool
    {
        return $this->role === 'operator_barang';
    }

    public function isOperatorMahasiswa(): bool
    {
        return $this->role === 'operator_mahasiswa';
    }
}

