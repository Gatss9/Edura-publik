<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// kalau kamu tidak pakai Sanctum / API, baris ini boleh dihapus:
use Laravel\Sanctum\HasApiTokens;
use App\Models\Kursus;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi massal
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    public function kursusDiampu()
{
    return $this->belongsToMany(Kursus::class, 'kursus_tutor','tutor_id', 'id_kursus')
    ->withTimestamps();
}


    /**
     * Kolom yang disembunyikan ketika model di-serialize
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Kolom yang di-cast otomatis oleh Eloquent
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    
    ];


    protected $attributes = [
        'role' => 'murid', // default role
    ];
}
