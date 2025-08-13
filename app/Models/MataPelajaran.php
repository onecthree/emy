<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;
    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'nama',
        'deskripsi',
        'status',
        'guru_id',
    ];

    // public function guru()
    // {
    //     return $this->belongsTo(Guru::class, 'guru_id');
    // }

    public function periodePelajaran()
    {
        return $this->belongsToMany(PeriodePelajaran::class, 'periode_pelajaran_mata_pelajaran', 'mata_pelajaran_id', 'periode_pelajaran_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

}
