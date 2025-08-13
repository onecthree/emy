<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsensiSiswa extends Model
{
    use HasFactory;
    protected $table = 'absensi_siswa';

    protected $fillable = [
        'siswa_id',
        'kelas_id',
        'mata_pelajaran_id',
        'tanggal',
        'kehadiran',
        'jenjang',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mataPelajaran()
    {
        return $this->hasOne(MataPelajaran::class, 'id', 'mata_pelajaran_id');
    }

        public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

}
