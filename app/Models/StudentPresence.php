<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPresence extends Model
{
    /* Table name */
    protected $table = 'student_presences';

    /* Primary key */
    protected $primaryKey = 'id';

    /* Should it auto-increments */
    public $incremeting = true;

    /* Fillable columns */
    protected $fillable = [
        'user_id',
        'kelas_id',
        'mata_pelajaran_id',
        'class_presence_id',
        'present',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
