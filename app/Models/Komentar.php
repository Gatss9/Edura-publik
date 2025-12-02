<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    use HasFactory;

    protected $table = 'komentars';

    protected $fillable = [
        'materi_id',
        'user_id',
        'parent_id',
        'komentar',
    ];

    /**
     * Komentar ini milik user (siswa atau tutor)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Komentar ini milik materi tertentu
     */
    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }

    /**
     * Relasi balasan komentar (reply)
     */
    public function replies()
    {
        return $this->hasMany(Komentar::class, 'parent_id')
                    ->with('user', 'replies')
                    ->orderBy('created_at', 'asc');
    }

    /**
     * Komentar utama (parent)
     */
    public function parent()
    {
        return $this->belongsTo(Komentar::class, 'parent_id');
    }
}