<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamQuest extends Model
{
    /* Table name */
    protected $table = 'exam_quests';

    /* Primary key */
    protected $primaryKey = 'id';

    /* Should it auto-increments */
    public $incremeting = true;

    /* Fillable columns */
    protected $fillable = [
        'exam_id',
        'user_id',
        'question_id',
        'no',
        'essay_answer',
        'multiple_choice_answer',
    ];
}
