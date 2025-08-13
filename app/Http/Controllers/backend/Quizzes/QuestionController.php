<?php

namespace App\Http\Controllers\backend\Quizzes;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use App\Enums\QuizType;

class QuestionController extends Controller
{
	protected User $user;
	protected ?Quiz $quiz;
	protected ?Question $question;
	protected int $quizId;
	protected int $questionNumber;
	protected array $multipleChoiceAnswers = [];
	protected int $code = 200;
	protected array $data = [];

	protected function getPlaceholder( int $quizId, int $questionNumber )
	{
		$this->quizId = $quizId;
		$this->questionNumber = $questionNumber;
	}

	public function getValidation( ?array &$errors = [] )
	{
		do {
			$this->quiz = Quiz::where('id', '=', $this->quizId)->first();
			if(! $this->quiz ) {
				$errors['question'] = 'Soal tidak ditemukan';
				break;
			}

			$this->question = Question::query()
				->where('quiz_id', '=', $this->quizId)
				->where('no', '=', $this->questionNumber)
				->first();
			if(! $this->question ) {
				$errors['question'] = 'Soal tidak ditemukan';
			}
		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function get( int $quizId, int $questionNumber )
	{
		$this->getAuth();
		$this->getPlaceholder($quizId, $questionNumber);

		do {
			if(! $this->getValidation($errors) ) {
				return abort(404);
			}

			$totalFilledQuestions = Question::query()
				->where('quiz_id', '=', $this->quiz->id)
				->where('question', '!=', null);
			if( $this->quiz->type === QuizType::Essay ) {
				$totalFilledQuestions->where('essay_answer', '!=', null);
			} else
			if( $this->quiz->type === QuizType::MultipleChoice ) {
				$totalFilledQuestions->where('multiple_choice_answer', '!=', null);
			}
			$totalFilledQuestions = $totalFilledQuestions->get();

			$this->question->multiple_choice_answer ??= [];
		} while(0);

        return view('backend.pages.quizzes.question', [
        	'idFilledQuestions' => $totalFilledQuestions->pluck('no')->toArray(),
        	'question' => $this->question,
        	'questionNumber' => $this->questionNumber,
        	'request' => $this->request,
        ]);
	}

	public function postValidation( ?array &$errors = [] )
	{
		$query = $this->request->query();

		do {
			$this->quiz = Quiz::where('id', '=', $this->quizId)->first();
			if(! $this->quiz ) {
				$errors['question'] = 'Soal tidak ditemukan';
				break;
			}

			$this->question = Question::query()
				->where('quiz_id', '=', $this->quizId)
				->where('no', '=', $this->questionNumber)
				->first();

			if(! $this->question ) {
				$errors['question'] = 'Soal tidak ditemukan';
			}
		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function post( int $quizId, int $questionNumber )
	{
		do {
			$this->getAuth();
			$this->getPlaceholder($quizId, $questionNumber); 

			if(! $this->postValidation($errors) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}

			$latestQuestion = Question::query()
				->where('quiz_id', '=', $this->quizId)
				->orderBy('no', 'DESC')
				->first();

			Question::create([
				'quiz_id' => $this->quizId,
				'no' => $latestQuestion->no + 1,
				'type' => $this->question->type,
			]);

			$this->quiz->total_questions += 1;
			$this->quiz->save();

			$this->data = [
				'status' => true,
			];
		} while(0);
	}

	public function putValidation( ?array &$errors = [] )
	{
		$query = $this->request->query();
		$post = $this->request->post();

		$this->question = Question::query()
			->where('quiz_id', '=', $this->quizId)
			->where('no', '=', $this->questionNumber)
			->first();

		if(! $this->question ) {
			$errors['question'] = 'Soal tidak ditemukan';
		} else
		if( isset($post['question']) ) {
			if( $this->question->type === QuizType::Essay ) {
				if(! isset($post['essay_answer']) ) {
					$errors['essay_answer'] = 'Kolom harus terisi';
				}
			} else
			if( $this->question->type === QuizType::MultipleChoice ) {
				if( count($post) > 2 ) {
					foreach( $post as $key => $value ) {
						if( preg_match('/^multiple\_choice\_[0-9]+$/i', $key) ) {
							if(! isset($value) ) {
								$errors[$key] = 'Kolom harus terisi';
							} else {
								$this->multipleChoiceAnswers []= $value;
							}
						}
					}
				} else {
					$errors['multiple_choice_answer'] = 'Kolom harus terisi';
				}
			}
		} else {
			if( $this->question->type === QuizType::Essay ) {
				if( isset($post['essay_answer']) ) {
					$errors['question'] = 'Kolom harus terisi';
				}
			} else
			if( $this->question->type === QuizType::MultipleChoice ) {
				$choices = 0;
				foreach( $post as $key => $value ) {
					if( preg_match('/^multiple\_choice\_[0-9]+$/i', $key) ) {
						if( isset($value) ) {
							$errors['question'] = 'Kolom harus terisi';
							break;
						}
						$choices += 1;
					}
				}

				if( isset($post['multiple_choice_answered']) ) {
					if(! is_numeric($post['multiple_choice_answered']) ) {
						$errors['multiple_choice_answered'] = 'Kolom harus berupa numerik';
					} else
					if( (int)$post['multiple_choice_answered'] < 1 ) {
						$errors['multiple_choice_answered'] = 'Jawaban tujuan tidak terjangkau';
					} else
					if( (int)$post['multiple_choice_answered'] > $choices ) {
						$errors['multiple_choice_answered'] = 'Jawaban tujuan tidak terjangkau';
					}
				}
			}
		}

		return !isset($errors) || !count($errors);
	}

	public function put( int $quizId, int $questionNumber )
	{
		$this->getAuth();
		$this->getPlaceholder($quizId, $questionNumber);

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

			$post = $this->request->post();

			$this->question->question = $post['question'];
			if( $this->question->type === QuizType::Essay ) {
				$this->question->essay_answer = $post['essay_answer'];
			} else
			if( $this->question->type === QuizType::MultipleChoice ) {
				$this->question->multiple_choice_answer = $this->multipleChoiceAnswers;
				$this->question->multiple_choice_answered = $post['multiple_choice_answered'] ?? null;
			}
			$this->question->save();

			$this->data = [
				'status' => true,
			];
		} while(0);

		return response($this->data, $this->code);
	}

	public function deleteValidation( ?array &$errors = [] )
	{
		$query = $this->request->query();

		do {
			$this->quiz = Quiz::where('id', '=', $this->quizId)->first();
			if(! $this->quiz ) {
				$errors['question'] = 'Soal tidak ditemukan';
				break;
			}

			$this->question = Question::query()
				->where('quiz_id', '=', $this->quizId)
				->where('no', '=', $this->questionNumber)
				->first();

			if(! $this->question ) {
				$errors['question'] = 'Soal tidak ditemukan';
			}
		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function delete( int $quizId, int $questionNumber )
	{
		do {
			$this->getAuth();
			$this->getPlaceholder($quizId, $questionNumber);

			if(! $this->deleteValidation($errors) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}

			$this->question->delete();

			$i = 1;
			foreach( $this->quiz->questions as $question ) {
				$question->no = $i;
				$question->save();
				$i += 1;
			}
			
			$this->quiz->total_questions -= 1;
			$this->quiz->save();

			$this->data = [
				'status' => true,
				'data' => [
					'latest_no' => $i,
				],
			];
		} while(0);

		return response($this->data, $this->code);	
	}
}