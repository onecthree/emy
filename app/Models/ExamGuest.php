<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamGuest extends Model
{
    /* Table name */
    protected $table = 'exam_guests';

    /* Primary key */
    protected $primaryKey = 'id';

    /* Should it auto-increments */
    public $incremeting = true;

    /* Fillable columns */
    protected $fillable = [
        'exam_id',
        'user_id',
        'orders',
        'corrections',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'orders' => 'array',
        'corrections' => 'array',
        'started_at' => 'datetime:Y-m-d H:i:s',
        'finished_at' => 'datetime:Y-m-d H:i:s',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'started_at',
        'finished_at',
    ];

    public function totalDuration()
    {
        $minutes = (int)$this->started_at->diffInMinutes($this->finished_at);
        return $minutes < 1 ? 1 : $minutes;
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function duration( ?Exam $exam )
    {
        return $this->started_at->addMinutes($exam->duration);
    }
}
