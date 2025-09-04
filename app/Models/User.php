<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi (mass assignable).
     */
    protected $fillable = [
        'name',
        'username',   // tambahkan username
        'password',
    ];

    /**
     * Kolom yang harus disembunyikan.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Kolom yang perlu casting.
     */
    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * Override agar autentikasi menggunakan `username`
     * bukan `email`.
     */
    public function getAuthIdentifierName()
    {
        return 'username';
    }
}
