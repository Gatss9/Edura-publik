<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materis';

    protected $fillable = [
        'user_id',
        'judul',
        'kategori',
        'deskripsi',
        'file',
        'gambar',
        'status',
        'validator_id',
        'alasan_tolak',
        'youtube_url', // ← TAMBAHKAN INI
        'id_kursus'
    ];

    // Tutor yang mengupload materi
    public function tutor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Validator yang menyetujui/menolak materi
    public function validator()
    {
        return $this->belongsTo(User::class, 'validator_id');
    }

    // KOMENTAR dari siswa & tutor
    public function komentar()
    {
        return $this->hasMany(Komentar::class, 'materi_id');
    }

    // Materi.php
    public function kursus()
    {
        return $this->belongsTo(Kursus::class, 'id_kursus', 'id_kursus');
    }


}