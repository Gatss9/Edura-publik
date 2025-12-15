<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kursus extends Model
{
    protected $table = 'kursus';

    protected $primaryKey = 'id_kursus';

    public $timestamps = true;

    protected $fillable = [
        'nama_kursus',
        'deskripsi',
        'tgl_dibuat',
        'kategori',
        'tingkatan'
    ];

    public function murid()
    {
        return $this->hasMany(KursusMurid::class, 'id_kursus', 'id_kursus');
    }

    public function materi()
    {
        return $this->hasMany(Materi::class, 'id_kursus');
    }

    public function tutors()
{
    return $this->belongsToMany(
        User::class,
        'kursus_tutor',
        'id_kursus',
        'tutor_id'
    )->withTimestamps();
}

}
