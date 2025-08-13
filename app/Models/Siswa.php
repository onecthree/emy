<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;
    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'periodic_id',
        'nisn',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'jenjang',
        'kelas_id',
        'no_hp'
    ];
    
    public static function boot() {
        parent::boot();

        static::creating(function (Siswa $item) {
            $item->periodic_id = Periodic::current()?->id ?? 1;
        });
    }

    // Siswa.php
    public function periodePelajaran()
    {
        return $this->belongsToMany(PeriodePelajaran::class, 'periode_pelajaran_siswa', 'siswa_id', 'periode_pelajaran_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isParticipantOfExam( ?Exam $exam ): bool
    {
        if(! $exam ) {
            return false;
        } else
        if(! $exam->haveSiswa($this) ) {
            return false;
        }

        return true;;
    }
}
