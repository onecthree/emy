<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\backend\AbsensiGuruController;
use App\Http\Controllers\backend\AbsensiSiswaController;
use App\Http\Controllers\backend\ELearningController;
use App\Http\Controllers\backend\GuruController;
use App\Http\Controllers\backend\JawabanController;
use App\Http\Controllers\backend\JenjangController;
use App\Http\Controllers\backend\JurusanController;
use App\Http\Controllers\backend\KelasController;
use App\Http\Controllers\backend\MataPelajaranController;
use App\Http\Controllers\backend\MateriController;
use App\Http\Controllers\backend\NilaiController;
use App\Http\Controllers\backend\RaportController;
use App\Http\Controllers\backend\SiswaController;
use App\Http\Controllers\backend\SoalController;
use App\Http\Controllers\backend\PengumumanController;
use App\Http\Controllers\backend\PeriodeController;
use App\Http\Controllers\backend\ProfileController;
use App\Http\Controllers\backend\UserController;
use App\Http\Controllers\backend\TahunAjaranController;
use App\Http\Controllers\backend\TugasController;
use App\Http\Controllers\backend\QuizzesController;
use App\Http\Controllers\backend\Quizzes\QuestionController;
use App\Http\Controllers\backend\ExamsController;
use App\Http\Controllers\backend\PeriodicController;
use App\Http\Controllers\backend\Periodic;
use App\Http\Controllers\backend\Exams;
use App\Http\Controllers\backend\TasksController;
use App\Http\Controllers\backend\Siswa\ScoresController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\backend\Presences;
use App\Http\Controllers\frontend\AboutController;
use App\Http\Controllers\frontend\BlogController;
use App\Http\Controllers\frontend\ContactController;
use App\Http\Controllers\frontend\CourseController;
use App\Http\Controllers\frontend\EventController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\PeriodicValidate;

Route::get('/', function () {
    return view('frontend.home');
});

// frontend
Route::get('about', [AboutController::class, 'index'])->name('about.frontend');
Route::get('course', [CourseController::class, 'index'])->name('course.frontend');
Route::get('event', [EventController::class, 'index'])->name('event.frontend');
Route::get('blog', [BlogController::class, 'index'])->name('blog.frontend');
Route::get('get-contact', [ContactController::class, 'index'])->name('contact.frontend');

Route::middleware(['auth', 'verified', 'admin', PeriodicValidate::class])
->group(function () {
    Route::post('/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('/logouts', [LoginController::class, 'logout'])->name('logouts');

    Route::resource('jenjang', JenjangController::class);
    Route::resource('jurusan', JurusanController::class);
    Route::resource('mapel', MataPelajaranController::class);
    Route::resource('kelas_admin', KelasController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('e_learning', ELearningController::class);
    Route::resource('soal', SoalController::class);
    Route::resource('jawaban', JawabanController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('nilai', NilaiController::class);
    Route::resource('raports', RaportController::class);
    Route::resource('absensi-guru', AbsensiGuruController::class);
    Route::resource('absensi_siswa', AbsensiSiswaController::class);
    Route::resource('pengumuman', PengumumanController::class);
    Route::resource('tahunajaran', TahunAjaranController::class);
    Route::resource('periode', PeriodeController::class);
    Route::resource('users', UserController::class);
    Route::resource('tugase', TugasController::class)->names('tugase');
    Route::resource('materi', MateriController::class);
    Route::resource('profile', ProfileController::class);
    Route::get('tugas/{tugas}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
    Route::get('profile/{user}', [ProfileController::class, 'show'])->name('profile.show');

    Route::get('/tasks', [TasksController::class, 'get'])->name('tasks');
    Route::get('/tasks/api', [TasksController::class, 'api'])->name('tasks.api');

    // Route::put('profile/{profile}', [ProfileController::class, 'update'])->name('profile.update');

    /* {{ Periodic */
    Route::get('/periodics', [ PeriodicController::class, 'get' ])->name('periodics');
    Route::put('/periodics', [ PeriodicController::class, 'put' ]);
    Route::get('/periodics/new', [ Periodic\NewController::class, 'get' ]);
    Route::post('/periodics/new', [ Periodic\NewController::class, 'post' ]);
    /* Periodic }} */

    /* {{ Scores */
    Route::get('/siswa/{id}/scores', [ ScoresController::class, 'get' ])->name('scores');
    /* Scores }} */

    /* {{ Quizzes */
    Route::get('/quizzes', [ QuizzesController::class, 'get' ])->name('quizzes');
    Route::post('/quizzes', [ QuizzesController::class, 'post' ]);
    Route::put('/quizzes', [ QuizzesController::class, 'put' ]);
    Route::delete('/quizzes', [ QuizzesController::class, 'delete' ]);

    Route::get('/quizzes/{quizId}/question/{questionNumber}', [ QuestionController::class, 'get' ])
        ->where(['quizId' => '[0-9]+', 'questionNumber' => '[0-9]+'])
        ->name('question');
    Route::put('/quizzes/{quizId}/question/{questionNumber}', [ QuestionController::class, 'put' ])
        ->where(['quizId' => '[0-9]+', 'questionNumber' => '[0-9]+'])
        ->name('question');
    Route::post('/quizzes/{quizId}/question/{questionNumber}', [ QuestionController::class, 'post' ])
        ->where(['quizId' => '[0-9]+', 'questionNumber' => '[0-9]+'])
        ->name('question');
    Route::delete('/quizzes/{quizId}/question/{questionNumber}', [ QuestionController::class, 'delete' ])
        ->where(['quizId' => '[0-9]+', 'questionNumber' => '[0-9]+'])
        ->name('question');
    /* Quizzes }} */

    /* {{ Exams */
    Route::get('/exams', [ ExamsController::class, 'get' ])->name('exams');
    Route::post('/exams', [ ExamsController::class, 'post' ]);
    Route::put('/exams', [ ExamsController::class, 'put' ]);
    Route::delete('/exams', [ ExamsController::class, 'delete' ]);
    Route::get('/exams/detail/{unique}', [ Exams\DetailController::class, 'get' ])
        ->where([ 'unique' => '[a-z0-9\-]+' ]);
    Route::get('/exams/quizzes', [ Exams\QuizzesController::class, 'get' ]);
    Route::get('/exams/classes', [ Exams\ClassesController::class, 'get' ]);

    Route::get('/exams/{unique}', [ Exams\GuestController::class, 'get' ])->name('exams_guest')
        ->where([ 'unique' => '[a-z0-9\-]+' ]);
    Route::post('/exams/{unique}', [ Exams\GuestController::class, 'post' ])
        ->where([ 'unique' => '[a-z0-9\-]+' ]);

    Route::get('/exams/{unique}/monitor/{siswaId}', [ Exams\Guest\MonitorController::class, 'get' ])
        ->where([ 'unique' => '[a-z0-9\-]+', 'siswaId' => '[0-9]+' ]);
    Route::put('/exams/{unique}/monitor/{siswaId}', [ Exams\Guest\MonitorController::class, 'put' ])
        ->where([ 'unique' => '[a-z0-9\-]+', 'siswaId' => '[0-9]+' ]);

    Route::get('/exams/{unique}/finished', [ Exams\GuestController::class, 'getFinished' ])->name('exams_guest_finished')
        ->where([ 'unique' => '[a-z0-9\-]+' ]);


    Route::get('/exams/{unique}/question/{questionNumber}', [ Exams\Guest\QuestionController::class, 'get' ])
        ->where(['unique' => '[a-z0-9\-]+', 'questionNumber' => '[0-9]+'])
        ->name('exam_quest');
    Route::put('/exams/{unique}/question/{questionNumber}', [ Exams\Guest\QuestionController::class, 'put' ])
        ->where(['unique' => '[a-z0-9\-]+', 'questionNumber' => '[0-9]+']);
    Route::post('/exams/{unique}/question/{questionNumber}', [ Exams\Guest\QuestionController::class, 'post' ])
        ->where(['unique' => '[a-z0-9\-]+', 'questionNumber' => '[0-9]+']);
    Route::delete('/exams/{unique}/question/{questionNumber}', [ Exams\Guest\QuestionController::class, 'delete' ])
        ->where(['unique' => '[a-z0-9\-]+', 'questionNumber' => '[0-9]+']);
    /* Exams }} */

    /* {{ Presence */
    Route::get('/kelas_admin/{id}/presences', [ Presences\ClassPresencesController::class, 'get' ]);
    Route::post('/kelas_admin/{id}/presences', [ Presences\ClassPresencesController::class, 'post' ]);
    Route::put('/kelas_admin/{id}/presences', [ Presences\ClassPresencesController::class, 'put' ]);

    Route::get('/siswa/{id}/presences', [ Presences\StudentPresencesController::class, 'get' ]);
    Route::get('/siswa/{id}/presences/subject', [
        Presences\StudentSubjectPresencesController::class, 'get'
    ]);
    /* Presence }} */

    Route::put('periode/{periode}', [PeriodeController::class, 'update'])->name('periode.update');
    Route::get('/get-siswa-by-kelas/{kelas_id}', [AbsensiSiswaController::class, 'getSiswaByKelas'])->name('siswa.by.kelas');

});

Auth::routes();
