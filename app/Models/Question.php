<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\QuizType;

class Question extends Model
{
    /* Table name */
    protected $table = 'questions';

    /* Primary key */
    protected $primaryKey = 'id';

    /* Should it auto-increments */
    public $incremeting = true;

    /* Fillable columns */
    protected $fillable = [
        'quiz_id',
        'no',
        'question',
        'type',
        'essay_answer',
        'multiple_choice_answer',
        'multiple_choice_answered',
    ];

    protected $casts = [
        'multiple_choice_answer' => 'object'
    ];

    protected function casts(): array
    {
        return [
            'type' => QuizType::class,
        ];
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }
}
