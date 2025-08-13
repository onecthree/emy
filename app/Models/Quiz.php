<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\QuizType;

class Quiz extends Model
{
    /* Table name */
    protected $table = 'quizzes';

    /* Primary key */
    protected $primaryKey = 'id';

    /* Should it auto-increments */
    public $incremeting = true;

    /* Fillable columns */
    protected $fillable = [
        'user_id',
        'mata_pelajaran_id',
        'title',
        'type',
        'total_questions',
    ];

    protected function casts(): array
    {
        return [
            'type' => QuizType::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'quiz_id');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function typeable()
    {
        return match($this->type) {
            QuizType::Essay => 'Esai',
            QuizType::MultipleChoice => 'Pilihan Ganda',
        };
    }
}
