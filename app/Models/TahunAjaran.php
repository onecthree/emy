<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'tahunajaran';
    protected $primaryKey = 'id';  // Pastikan kalau menggunakan ID
    protected $fillable = [
        'tahun_ajaran',
    ];
}
