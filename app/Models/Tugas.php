<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    // Tentukan koneksi database yang digunakan
    protected $connection = 'mysql'; // Atur ke "mysql" untuk koneksi ke database MySQL

    protected $table = 'tugas';

    protected $fillable = [
        'tanggal_pembuatan',
        'tanggal_pengiriman',
        'file',
        'kelas_id',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function getRouteKeyName()
    {
        return 'id'; // default, boleh dihapus kalau tidak diubah
    }

    public function todoItems()
    {
        return $this->hasMany(TodoItem::class);
    }
}
