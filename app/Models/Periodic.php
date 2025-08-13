<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periodic extends Model
{
    /* Table name */
    protected $table = 'periodics';

    /* Primary key */
    protected $primaryKey = 'id';

    /* Should it auto-increments */
    public $incremeting = true;

    /* Fillable columns */
    protected $fillable = [
        'from_year',
        'to_year',
    ];  

    public static function current()
    {
        return Periodic::query()
            ->orderBy('id', 'desc')
            ->first();
    }

    public function readable()
    {
        return "{$this->from_year} - {$this->to_year}";
    }
}
