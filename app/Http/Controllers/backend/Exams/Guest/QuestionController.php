<?php

namespace App\Http\Controllers\backend\Exams\Guest;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\ExamGuest;
use App\Models\ExamQuest;
use App\Models\Exam;
use Illuminate\Http\Request;
use App\Enums\QuizType;

class QuestionController extends Controller
{
	protected User $user;
	protected ?Quiz $quiz;
	protected ?Exam $exam;
	protected ?Question $question;
	protected ?ExamGuest $examGuest;
	protected ?ExamQuest $examQuest;
	protected string $unique;
	protected int $questionNumber;
	protected ?string $choiceAnswer = null;
	protected int $code = 200;
	protected array $data = [];

	public function __construct(
		protected Request $request,
	)
	{
		// TODO
	}

	protected function getAuth()
	{
		$this->user = auth('web')->user();
	}

	protected function getPlaceholder( string $unique, int $questionNumber )
	{
		$this->unique = $unique;
		$this->questionNumber = $questionNumber;
	}

	protected function ifExamGuestOngoing()
	{
		if( $this->examGuest && $this->examGuest->finished_at ) {
			return false;
		}		

		$startedAt = $this->exam->started_at->addMinutes($this->exam->duration);
		if( $startedAt->toDateTime() <= (new \DateTime('now')) ) {
			$this->exam->finished_at = new \DateTime('now');
			$this->exam->save();
		}
		
		$startedAt = $this->examGuest->started_at->addMinutes($this->exam->duration);
		if( $startedAt->toDateTime() <= (new \DateTime('now')) ) {
			if( $this->exam->finished_at ) {
				$this->examGuest->finished_at = $startedAt;
			} else {
				$this->examGuest->finished_at = new \DateTime('now');
			}
			$this->examGuest->save();
			return false;
		}

		return true;
	}

	public function getValidation( ?array &$errors = [] )
	{
		do {
			$this->exam = Exam::where('unique', '=', $this->unique)->first();
			if(! $this->exam ) {
				$errors['unique'] = 'Ujian tidak ditemukan';
				break;
			}

			$this->examGuest = ExamGuest::query()
				->where('exam_id', '=', $this->exam->id)
				->where('user_id', '=', $this->user->id)
				->first();
			if(! $this->examGuest ) {
				$errors['unique'] = 'Ujian tamu tidak ditemukan';
				break;
			}

			$this->question = Question::query()
				->where('quiz_id', '=', $this->exam->quiz->id)
				->where('no', '=', $this->examGuest->orders[$this->questionNumber - 1] ?? -1)
				->first();
			if(! $this->question ) {
				$errors['question'] = 'Soal tidak ditemukan';
			}

			$this->examQuest = ExamQuest::query()
				->where('exam_id', '=', $this->exam->id)
				->where('user_id', '=', $this->user->id)
				->where('no', '=', $this->examGuest->orders[$this->questionNumber - 1] ?? -1)
				->first();
		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function get( string $unique, int $questionNumber )
	{
		$this->getAuth();
		$this->getPlaceholder($unique, $questionNumber);

		do {
			if(! $this->getValidation($errors) ) {
				return abort(404);
			}

			if(! $this->ifExamGuestOngoing() ) {
				return redirect("/exams/{$this->unique}/finished");
			}
		} while(0);

		$user = $this->user;
		$question = $this->question;
		$exam = $this->exam;
		$examGuest = $this->examGuest;
		$answeredQuestions = (function() use( $user, $question, $exam, $examGuest ) {
			return ExamQuest::query()
				->where('exam_id', '=', $exam->id)
				->where('user_id', '=', $user->id)
				->where(function( $db ) use( $exam ) {
					if( $exam->quiz->type === QuizType::Essay ) {
						$db->where('essay_answer', '!=', null);
					} else
					if( $exam->quiz->type === QuizType::MultipleChoice ) {
						$db->where('multiple_choice_answer', '!=', null);
					}
				})
				->get()->map(function( $record ) use( $examGuest ){
					// return $examGuest->orders[$record->no - 1];
					return array_search($record->no, $examGuest->orders);
				});
		})();
		$this->question->multiple_choice_answer ??= [];	

        return view('backend.pages.exams.guest.question', [
        	'answeredQuestions' => $answeredQuestions->toArray(),
        	'unique' => $this->unique,
        	'exam' => $this->exam,
        	'question' => $this->question,
        	'questionNumber' => $this->questionNumber,
        	'request' => $this->request,
        	'examQuest' => $this->examQuest,
        	'examGuest' => $this->examGuest,
        ]);
	}

	public function postValidation( ?array &$errors = [] )
	{
		do {
			$this->exam = Exam::where('unique', '=', $this->unique)->first();
			if(! $this->exam ) {
				$errors['unique'] = 'Ujian tidak ditemukan';
				break;
			}

			$this->examGuest = ExamGuest::query()
				->where('exam_id', '=', $this->exam->id)
				->where('user_id', '=', $this->user->id)
				->first();
			if(! $this->examGuest ) {
				$errors['unique'] = 'Ujian tamu tidak ditemukan';
				break;
			}

			$this->question = Question::query()
				->where('quiz_id', '=', $this->exam->quiz->id)
				->where('no', '=', $this->examGuest->orders[$this->questionNumber - 1] ?? -1)
				->first();
			if(! $this->question ) {
				$errors['question'] = 'Soal tidak ditemukan';
			}

			$this->examQuest = ExamQuest::query()
				->where('exam_id', '=', $this->exam->id)
				->where('user_id', '=', $this->user->id)
				->where('no', '=', $this->examGuest->orders[$this->questionNumber - 1] ?? -1)
				->first();
		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function post( string $unique, int $questionNumber )
	{
		do {
			$this->getAuth();
			$this->getPlaceholder($unique, $questionNumber); 

			if(! $this->postValidation($errors) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}

			if(! $this->ifExamGuestOngoing() ) {
				return redirect("/exams/{$this->unique}/finished");
			}

			$this->examGuest->finished_at = new \DateTime('now');
			$this->examGuest->save();

			$this->data = [
				'status' => true,
			];
		} while(0);
	}

	public function putValidation( ?array &$errors = [] )
	{
		$query = $this->request->query();
		$post = $this->request->post();
		do {
			$this->exam = Exam::where('unique', '=', $this->unique)->first();
			if(! $this->exam ) {
				$errors['unique'] = 'Ujian tidak ditemukan';
				break;
			}

			$this->examGuest = ExamGuest::query()
				->where('exam_id', '=', $this->exam->id)
				->where('user_id', '=', $this->user->id)
				->first();
			if(! $this->examGuest ) {
				$errors['unique'] = 'Ujian tamu tidak ditemukan';
				break;
			}

			$this->question = Question::query()
				->where('quiz_id', '=', $this->exam->quiz->id)
				->where('no', '=', $this->examGuest->orders[$this->questionNumber - 1] ?? -1)
				->first();
			if(! $this->question ) {
				$errors['question'] = 'Soal tidak ditemukan';
			}

			$this->examQuest = ExamQuest::query()
				->where('exam_id', '=', $this->exam->id)
				->where('user_id', '=', $this->user->id)
				->where('no', '=', $this->examGuest->orders[$this->questionNumber - 1] ?? -1)
				->first();

			if( $this->question->type === QuizType::Essay ) {
				// TODO
			} else
			if( $this->question->type === QuizType::MultipleChoice ) {
				if( isset($post['choice_answer']) ) {
					$num = $post['choice_answer'];
					if(! is_numeric($num) ) {
						$errors['multiple_choice'] = 'Format jawaban tidak sesuai';
					} else
					if( (int)$num < 0 ) {
						$errors['multiple_choice'] = 'Format jawaban tidak sesuai';
					} else {
						$this->choiceAnswer = $num;
					}
				}
			}
		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function put( string $unique, int $questionNumber )
	{
		$this->getAuth();
		$this->getPlaceholder($unique, $questionNumber);

		do {
			$this->getAuth();

			if(! $this->putValidation($errors) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}

			if(! $this->ifExamGuestOngoing() ) {
				return redirect("/exams/{$this->unique}/finished");
			}

			$post = $this->request->post();

			if(! $this->examQuest ) {
				$this->examQuest = new ExamQuest;
				$this->examQuest->exam_id = $this->exam->id;
				$this->examQuest->user_id = $this->user->id;
				$this->examQuest->question_id = $this->question->id;
				$this->examQuest->no = $this->examGuest->orders[$this->questionNumber - 1] ?? -1;
			}
			if( $this->question->type === QuizType::Essay ) {
				$this->examQuest->essay_answer = $post['essay_answer'];
			} else
			if( $this->question->type === QuizType::MultipleChoice ) {
				$this->examQuest->multiple_choice_answer = $this->choiceAnswer;
			}
			$this->examQuest->save();

			$this->data = [
				'status' => true,
			];
		} while(0);

		return response($this->data, $this->code);
	}

	public function deleteValidation( ?array &$errors = [] )
	{
		$query = $this->request->query();
		$post = $this->request->post();
		do {
			$this->exam = Exam::where('unique', '=', $this->unique)->first();
			if(! $this->exam ) {
				$errors['unique'] = 'Ujian tidak ditemukan';
				break;
			}

			$this->examGuest = ExamGuest::query()
				->where('exam_id', '=', $this->exam->id)
				->where('user_id', '=', $this->user->id)
				->first();
			if(! $this->examGuest ) {
				$errors['unique'] = 'Ujian tamu tidak ditemukan';
				break;
			}

			$this->question = Question::query()
				->where('quiz_id', '=', $this->exam->quiz->id)
				->where('no', '=', $this->examGuest->orders[$this->questionNumber - 1] ?? -1)
				->first();
			if(! $this->question ) {
				$errors['question'] = 'Soal tidak ditemukan';
			}

			$this->examQuest = ExamQuest::query()
				->where('exam_id', '=', $this->exam->id)
				->where('user_id', '=', $this->user->id)
				->where('no', '=', $this->examGuest->orders[$this->questionNumber - 1] ?? -1)
				->first();
		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function delete( string $unique, int $questionNumber )
	{
		do {
			$this->getAuth();
			$this->getPlaceholder($unique, $questionNumber);

			if(! $this->deleteValidation($errors) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}

			if(! $this->ifExamGuestOngoing() ) {
				return redirect("/exams/{$this->unique}/finished");
			}

			$this->examQuest->essay_answer = null;
			$this->examQuest->multiple_choice_answer = null;
			$this->examQuest->save();

			$this->data = [
				'status' => true,
			];
		} while(0);

		return response($this->data, $this->code);	
	}
}