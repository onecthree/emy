<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    /* Table name */
    protected $table = 'presences';

    /* Primary key */
    protected $primaryKey = 'id';

    /* Should it auto-increments */
    public $incremeting = true;

    /* Fillable columns */
    protected $fillable = [
        'user_id',
        'kelas_id',
        'user_type',
        'present',
    ];
}
