<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KursusMurid extends Model
{
    protected $table = 'kursus_murid';

        protected $fillable = ['user_id','id_kursus' ,'materi_id', 'status', 'progress'];

    public function materi()
    {
        return $this->belongsTo(Materi::class, 'materi_id');
    }

    public function kursus()
    {
        return $this->belongsTo(Kursus::class, 'id_kursus', 'id_kursus');
    }

    // relasi ke tabel users
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // relasi kursus mengarah ke tabel materi (materi = kursus)
    
}