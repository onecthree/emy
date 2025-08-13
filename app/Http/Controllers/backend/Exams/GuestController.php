<?php

namespace App\Http\Controllers\backend\Exams;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Exam;
use App\Models\ExamGuest;
use App\Models\ExamQuest;
use App\Enums\QuizType;
use Illuminate\Http\Request;

class GuestController extends Controller
{
	protected User $user;
	protected ?Exam $exam;
	protected ?ExamGuest $examGuest;
	protected int $code = 200;
	protected int $limit = 5;
	protected ?string $unique = null;
	protected array $data = [];

	protected function getAuth()
	{
		$this->user = auth('web')->user();
	}

	protected function getPlaceholder( string $unique )
	{
		$this->unique = $unique;
	}

	protected function ifExamGuestOngoing()
	{
		if( $this->examGuest && $this->examGuest->finished_at ) {
			return false;
		}		
		return true;
	}

	public function getValidation( ?array &$errors = [] )
	{
		$query = $this->request->query();

		do {
			if(! isset($this->unique) ) {
				$errors['unique'] = 'Kolom harus terisi';
				break;
			}
			$this->exam = Exam::query()
				->where('periodic_id', '=', $this->periodic->id)
				->where('unique', '=', $this->unique)
				->first();
			if(! $this->exam ) {
				$errors['unique'] = 'Ujian tidak ditemukan';
			}
		} while(0);

		$this->examGuest = ExamGuest::query()
			->where('exam_id', '=', $this->exam?->id)
			->where('user_id', '=', $this->user->id)
			->first();

		return !isset($errors) || !count($errors);
	}

	public function get( string $unique )
	{
		do {
			$this->getAuth();
			$this->getPlaceholder($unique);

			if(! $this->getValidation($errors) ) {
				return abort(404);
			}
			if( $this->examGuest ) {
				return redirect("/exams/{$this->unique}/question/1");
			} else
			if(! $this->user->periodicSiswa($this->periodic)?->isParticipantOfExam($this->exam) ) {
				return view('backend.pages.exams.guest-not-participant', [
					'exam' => $this->exam,
					'request' => $this->request,
				]);
			}
		} while(0);

		return view('backend.pages.exams.guest', [
			'exam' => $this->exam,
			'request' => $this->request,
		]);
	}

	public function getFinished( string $unique )
	{
		do {
			$this->getAuth();
			$this->getPlaceholder($unique);

			if(! $this->getValidation($errors) ) {
				return abort(404);
			}

			if( $this->ifExamGuestOngoing() ) {
				return redirect("/exams/{$this->unique}/question/1");
			}
		} while(0);

		$exam = $this->exam;
		$totalAnswerFilled = ExamQuest::query()
			->where('exam_id', '=', $this->exam->id)
			->where('user_id', '=', $this->user->id)
			->where(function( $db ) use( $exam ) {
				if( $exam->quiz->type === QuizType::Essay ) {
					$db->where('essay_answer', '!=', null);
				} else
				if( $exam->quiz->type === QuizType::MultipleChoice ) {
					$db->where('multiple_choice_answer', '!=', null);
				} 
			})
			->count();
		
		return view('backend.pages.exams.guest-finished', [
			'totalAnswerFilled' => $totalAnswerFilled,
			'exam' => $this->exam,
			'examGuest' => $this->examGuest,
			'request' => $this->request,
		]);
	}

	public function postValidation( ?array &$errors = [] )
	{
		$query = $this->request->query();
		$post = $this->request->post();

		if(! isset($this->unique) ) {
			$errors['unique'] = 'Kolom harus terisi';
		} else
		if(! ($this->exam = Exam::where('unique', '=', $this->unique)->first()) ) {
			$errors['unique'] = 'Ujian tidak ditemukan';
		}

		return !isset($errors) || !count($errors);
	}

	protected function randOrder( int $max )
	{
		$arr = [];
		for( $i = 0; $i < $max; $i += 1 ) {
			rand_tt:
			$rand = rand(1, $max);
			if( in_array($rand, $arr) ) {
				goto rand_tt;
			}
			$arr []= $rand;
		}

		return $arr;
	}

	public function post( string $unique )
	{
		do {
			$this->getAuth();
			$this->getPlaceholder($unique);

			if(! $this->getValidation($errors) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}

			ExamGuest::create([
				'exam_id' => $this->exam->id,
				'user_id' => $this->user->id,
				'orders' => $this->randOrder($this->exam->quiz->total_questions),
				'started_at' => new \DateTime('now'),
			]);

			$this->data = [
				'status' => true,
			];
		} while(0);

		return response($this->data, $this->code);
	}
}