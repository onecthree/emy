<?php

namespace App\Http\Controllers\backend\Exams\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\ExamGuest;
use App\Models\ExamQuest;
use App\Models\Exam;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Enums\QuizType;

class MonitorController extends Controller
{
	protected ?User $user;
	protected ?Siswa $siswa;
	protected ?Quiz $quiz;
	protected ?Exam $exam;
	protected ?Question $question;
	protected ?ExamGuest $examGuest;
	protected ?ExamQuest $examQuest;
	protected array $corrections;
	protected string $unique;
	protected int $siswaId;
	protected ?string $choiceAnswer = null;
	protected int $code = 200;
	protected array $data = [];

	protected function getPlaceholder( string $unique, int $siswaId )
	{
		$this->unique = $unique;
		$this->siswaId = $siswaId;
	}

	public function getValidation( ?array &$errors = [] )
	{
		do {
			$this->exam = Exam::where('unique', '=', $this->unique)->first();
			if(! $this->exam ) {
				$errors['unique'] = 'Ujian tidak ditemukan';
				break;
			}

			$this->siswa = Siswa::query()
				->where('id', '=', $this->siswaId)
				->first();
			if(! $this->siswa ) {
				$errors['siswaId'] = 'Siswa tidak ditemukan';
				break;
			}

			$this->examGuest = ExamGuest::query()
				->where('exam_id', '=', $this->exam->id)
				->where('user_id', '=', $this->siswa->user->id)
				->first();
			if(! $this->examGuest ) {
				$errors['unique'] = 'Ujian tamu tidak ditemukan';
				break;
			}
		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function get( string $unique, int $siswaId )
	{
		$this->getAuth();
		$this->getPlaceholder($unique, $siswaId);

		do {
			if(! $this->getValidation($errors) ) {
				return abort(404);
			}
		} while(0);

		$exam = $this->exam;
		$siswa = $this->siswa;
		$answers = (function() use( $exam, $siswa ) {
			$tmp = [];
	    	foreach( $exam->quiz->questions as $index => $question ) {
	    		$tmp []= ExamQuest::query()
	    			->where('exam_id', '=', $exam->id)
	    			->where('user_id', '=', $siswa->user->id)
	    			->where('question_id', '=', $question->id)
	    			->first();
	    	}
	    	return $tmp;
		})();

		return view('backend.pages.exams.guest.monitor', [
			'exam' => $this->exam,
			'siswa' => $this->siswa,
			'exam' => $this->exam,
			'answers' => $answers,
			'examGuest' => $this->examGuest,
		]);
	}

	public function putValidation( ?array &$errors = [] )
	{
		do {
			$post = $this->request->post();
			if(! isset($post['corrections']) ) {
				$errors['corrections'] = 'Kolom harus terisi';
				break;
			}
			$this->corrections = json_decode($post['corrections'], true);
			if( json_last_error() !== JSON_ERROR_NONE ) {
				$errors['corrections'] = 'Format data tidak didukung';
				break;
			}
			if( empty($this->corrections) ) {
				$errors['corrections'] = 'Koreksi soal terlebih dahulu';
				break;
			}

			$this->exam = Exam::where('unique', '=', $this->unique)->first();
			if(! $this->exam ) {
				$errors['unique'] = 'Ujian tidak ditemukan';
				break;
			}

			$this->siswa = Siswa::query()
				->where('id', '=', $this->siswaId)
				->first();
			if(! $this->siswa ) {
				$errors['siswaId'] = 'Siswa tidak ditemukan';
				break;
			}

			$this->examGuest = ExamGuest::query()
				->where('exam_id', '=', $this->exam->id)
				->where('user_id', '=', $this->siswa->user->id)
				->first();
			if(! $this->examGuest ) {
				$errors['unique'] = 'Ujian tamu tidak ditemukan';
				break;
			}
		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function put( string $unique, int $siswaId )
	{
		$this->getAuth();
		$this->getPlaceholder($unique, $siswaId);

		do {
			if(! $this->putValidation($errors) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}
			// dd($this->examGuest->exam);
			$post = $this->request->post();
			$this->examGuest->corrections = $this->corrections;
			$this->examGuest->score = (fn() => 
				array_reduce($this->corrections, function( $c, $i ) {
					$c += $i;
					return $c;
				})
			)() * (100 / $this->examGuest->exam->quiz->total_questions);
			$this->examGuest->save();

			$this->data = [
				'status' => true,
			];
		} while(0);

		return response($this->data, $this->code);
	}
}