<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassPresence extends Model
{
    /* Table name */
    protected $table = 'class_presences';

    /* Primary key */
    protected $primaryKey = 'id';

    /* Should it auto-increments */
    public $incremeting = true;

    /* Fillable columns */
    protected $fillable = [
        'kelas_id',
        'mata_pelajaran_id',
        'date',
    ];

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }
}
