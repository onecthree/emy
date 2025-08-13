<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    /* Table name */
    protected $table = 'exams';

    /* Primary key */
    protected $primaryKey = 'id';

    /* Should it auto-increments */
    public $incremeting = true;

    /* Fillable columns */
    protected $fillable = [
        'quiz_id',
        'user_id',
        'kelas_id',
        'title',
        'unique',
        'password',
        'duration',
        'started_at',
        'finished_at',
    ];  

    protected $casts = [
        'started_at' => 'datetime:Y-m-d H:i:s',
        'finished_at' => 'datetime:Y-m-d H:i:s',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'started_at',
        'finished_at',
    ];

    public static function boot() {
        parent::boot();

        static::creating(function (Exam $item) {
            $item->periodic_id = Periodic::current()?->id ?? 1;
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function periodicKelas( string|int $periodicId )
    {
        return Kelas::query()
            ->where('id', '=', $this->kelas_id)
            ->where('periodic_id', '=', $periodicId)
            ->first();
    }

    public function totalFilledSiswas()
    {
        return ExamGuest::query()
            ->where('exam_id', '=', $this->id)
            ->count();
    }

    public function getTitle()
    {
        return $this->title ?? $this->quiz->title;
    }

    public function haveSiswa( ?Siswa $siswa )
    {
        return $siswa->kelas_id === $this->kelas_id;
    }

    public function finishedAt()
    {
        return $this->started_at->addMinutes($this->duration);
    }
}
