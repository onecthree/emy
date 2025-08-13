<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodePelajaran extends Model
{
    use HasFactory;

    protected $table = 'periode_pelajaran';

    protected $fillable = [
        'tahun_ajaran',
        'guru_id',
        'kelas_id',
        'status',
    ];

    // Relasi
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
 // PeriodePelajaran.php
    public function mataPelajaran()
    {
        return $this->belongsToMany(MataPelajaran::class, 'periode_pelajaran_mata_pelajaran', 'periode_pelajaran_id', 'mata_pelajaran_id');
    }

    public function siswa()
    {
        return $this->belongsToMany(Siswa::class, 'periode_pelajaran_siswa', 'periode_pelajaran_id', 'siswa_id');
    }



}
