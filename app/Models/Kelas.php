<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;
    protected $table = 'kelas';

    protected $fillable = [
        'jurusan_id',
        'nama',
        'tingkat',
        'jenjang',
    ];
    
    public static function boot() {
        parent::boot();

        static::creating(function (Kelas $item) {
            $item->periodic_id = Periodic::current()?->id ?? 1;
        });
    }

    public function materis()
    {
        return $this->hasMany(Materi::class);
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }

    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    public function user()
    {
        return $this->hasMany(User::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function readable()
    {
        return 'Kelas '.$this->nama.' ('.$this->tingkat.')';
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }

    public function totalSiswas()
    {
        return Siswa::where('kelas_id', '=', $this->id)->count();
    }

    public function periodic()
    {
        return $this->belongsTo(Periodic::class, 'periodic_id');
    }
}
