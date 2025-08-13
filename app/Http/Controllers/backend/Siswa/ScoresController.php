<?php

namespace App\Http\Controllers\backend\Siswa;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Exam;
use App\Models\ExamGuest;
use App\Models\Siswa;
use App\Enums\QuizType;
use App\Models\MataPelajaran;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;

class ScoresController extends Controller
{
	protected Siswa $siswa;
	protected User $user;
	protected ?Exam $exam;
	protected int $id;
	protected int $code = 200;
	protected int $limit = 5;
	protected int $page = 1;
	protected ?int $subject = 5;
	protected array $data = [];

	protected function getPlaceholder( int $id )
	{
		$this->id = $id;
	}

	protected function getHtml()
	{
		$query =  $this->request->query();
		if( !isset($query['page']) || !is_numeric($query['page']) ) {
			return redirect("/siswa/{$this->id}/scores?page=1");
		}

		$examGuest = ExamGuest::query()
			->join('exams',
				'exams.id', '=', 'exam_guests.exam_id')
            ->where('exams.periodic_id', '=', $this->periodic->id)
			->where('exam_guests.user_id', '=', $this->siswa->user->id);

		$mataPelajarans = MataPelajaran::all();

        return view('backend.pages.siswa.scores', [
			'page' => $query['page'],
			'limit' => $this->limit,
			'siswa' => $this->siswa,
			'subject' => $this->subject ?? 0,
			'mataPelajarans' => $mataPelajarans,
        	'totalExams' => $examGuest->count(),
        ]);
	}

	protected function getJson()
	{	
		$query =  $this->request->query();
		if( !isset($query['page']) || !is_numeric($query['page']) ) {
			return redirect("/siswa/{$this->id}/scores?page=1");
		}

		$limit = $this->limit;
		$skip = $this->page;
		$skip = $skip > 1 ? ($skip - 1) * $this->limit : 0;

		$totalExams = ExamGuest::query()
			->join('exams',
				'exams.id', '=', 'exam_guests.exam_id')
			->join('quizzes',
				'quizzes.id', '=', 'exams.quiz_id')
			->where('quizzes.mata_pelajaran_id', $this->subject ? '=' : '!=', $this->subject)
            ->where('exams.periodic_id', '=', $this->periodic->id)
			->where('exam_guests.user_id', '=', $this->siswa->user->id)
			->count();
		$exams = ExamGuest::query()
			->join('exams',
				'exams.id', '=', 'exam_guests.exam_id')
			->join('quizzes',
				'quizzes.id', '=', 'exams.quiz_id')
			->where('quizzes.mata_pelajaran_id', $this->subject ? '=' : '!=', $this->subject)
            ->where('exams.periodic_id', '=', $this->periodic->id)
			->where('exam_guests.user_id', '=', $this->siswa->user->id)
			->skip($skip)
			->take($this->limit)
			->get();

		$examsArray = $exams->map(function( $row ) use( $skip, $limit ) {
			return [
				'id' => $row->id,
				'title' => $row->exam->getTitle(),
				'mata_pelajaran' => $row->exam->quiz->mataPelajaran->nama,
				'tipe' => $row->exam->quiz->typeable(),
				'score' => $row->score !== null ? "{$row->score}/100" : 'Belum dinilai',
			];
		});

		return response()->json([
			'status' => true,
			'data' => [
				'total_exams' => $totalExams,
				'exams' => $examsArray,
			],
		]);
	}


	public function getValidation( ?array &$errors = [] )
	{
		$post = $this->request->post();
		
		$this->siswa = Siswa::where('id', '=', $this->id)->first();
		if(! $this->siswa ) {
			$errors['siswa'] = 'Data tidak ditemukan';
		}

		if( ($this->page = (int)$this->request->query('page')) === null ) {
			$errors['page'] = 'Kolom harus terisi';
		} else
		if(! is_numeric($this->page) ) {
			$errors['page'] = 'Harus berupa numerik';
		} else
		if( (int)$this->page < 1 ) {
			$errors['page'] = 'Data ditemukan';
		}

		if( ($this->subject = (int)$this->request->query('subject')) === null ) {
			$errors['subject'] = 'Kolom harus terisi';
		} else
		if(! is_numeric($this->subject) ) {
			$errors['subject'] = 'Harus berupa numerik';
		} else
		if( (int)$this->subject < 0 ) {
			$errors['subject'] = 'Data ditemukan';
		}

		$this->subject = $this->subject ?: null;

		return !isset($errors) || !count($errors);
	}

	public function get( int $id )
	{
		$this->getAuth();
		$this->getPlaceholder($id);

		if(! $this->getValidation($errors) ) {
			if( isset($errors['siswa']) ) {
				return abort(404);
			} else
			if( isset($errors['page']) || isset($errors['subject']) ) {
				return redirect('/'. $this->request->path() .'?page=1&subject=0');
			}
		}

		switch( $this->request->header('content-type') ) {
			case 'application/json':
				return $this->getJson();
			break;
			default:
				return $this->getHtml();
			break;
		}

		return abort(404);
	}
}