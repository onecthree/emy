<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\MataPelajaran;
use App\Enums\QuizType;
use Illuminate\Http\Request;

class QuizzesController extends Controller
{
	protected User $user;
	protected ?Quiz $quiz;
	protected ?MataPelajaran $mataPelajaran;
	protected int $code = 200;
	protected int $limit = 5;
	protected array $data = [];	
	
	protected function getHtml()
	{
		$query =  $this->request->query();
		if( !isset($query['page']) || !is_numeric($query['page']) ) {
			return redirect('/quizzes?page=1');
		}

		$mataPelajarans = MataPelajaran::query()
			->where('status', '=', 'Aktif')
			->get();

        return view('backend.pages.quizzes', [
			'page' => $query['page'],
			'limit' => $this->limit,
			'mataPelajarans' => $mataPelajarans,
        	'totalQuizMakers' => Quiz::distinct('user_id')->count(),
        	'totalQuizzes' => Quiz::count(),
        ]);
	}

	protected function getJson()
	{	
		$query =  $this->request->query();
		if( !isset($query['page']) || !is_numeric($query['page']) ) {
			return redirect('/quizzes?page=1');
		}

		$limit = $this->limit;
		$skip = (int)$query['page'];
		$skip = $skip > 1 ? ($skip - 1) * $this->limit : 0;

		$totalQuizzes = Quiz::count();
		$quizzes = Quiz::query()
			->skip($skip)
			->take($this->limit)
			->get();

		$quizzesArray = $quizzes->map(function( $row ) use( $skip, $limit ) {
			$totalFilledQuestions = Question::query()
				->skip($skip)
				->take($limit)
				->where('quiz_id', '=', $row->id)
				->where('question', '!=', null);
			if( $row->type === QuizType::Essay ) {
				$totalFilledQuestions->where('essay_answer', '!=', null);
			} else
			if( $row->type === QuizType::MultipleChoice ) {
				$totalFilledQuestions->where('multiple_choice_answer', '!=', null);
			}

			return [
				'id' => $row->id,
				'maker' => $row->user->name,
				'title' => $row->title,
				'type' => $row->type->getLabel(),
				'mata_pelajaran' => $row->mataPelajaran->nama,
				'total_filled_questions' => $totalFilledQuestions->count(),
				'total_questions' => $row->total_questions,
			];
		});

		return response()->json([
			'status' => true,
			'data' => [
				'total_quizzes' => $totalQuizzes,
				'quizzes' => $quizzesArray,
			],
		]);
	}

	public function get( Request $request )
	{
		// dd($request->cookie('periodic'));
		$this->getAuth();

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

	public function postValidation( ?array &$errors = [] )
	{
		$post = $this->request->post();
		
		if(! isset($post['title']) ) {
			$errors['title'] = 'Kolom harus terisi';
		} else
		if( ($len = strlen($post['title'])) && ($len < 5 || $len > 55) ) {
			$errors['title'] = 'Isi dengan 5-55 karakter';;
		}

		if(! isset($post['type']) ) {
			$errors['type'] = 'Kolom harus diplih';
		} else
		if(! in_array($post['type'], [ 'essay', 'multiple_choice' ]) ) {
			$errors['type'] = 'Tipe kuis tidak tersedia';
		}

		if(! isset($post['subject_id']) ) {
			$errors['subject_id'] = 'Kolom harus diplih';
		} else
		if(! is_numeric($post['subject_id']) ) {
			$errors['subject_id'] = 'Kolom harus berupa numerik';
		} else
		if( (int)$post['subject_id'] < 1 ) {
			$errors['subject_id'] = 'Data tidak ditemukan';
		} else
		if( (int)$post['subject_id'] < 1 ) {
			$errors['subject_id'] = 'Data tidak ditemukan';
		} else
		if(! ($this->mataPelajaran = MataPelajaran::where('id', '=', $post['subject_id'])->first()) ) {
			$errors['subject_id'] = 'Data tidak ditemukan';	
		}


		if(! isset($post['total_questions']) ) {
			$errors['total_questions'] = 'Kolom harus terisi';
		} else
		if(! is_numeric($post['total_questions']) ) {
			$errors['total_questions'] = 'Kolom harus berupa numerik';
		} else
		if(! in_array($post['total_questions'], [ '5', '10', '20' ]) ) {
			$errors['total_questions'] = 'Jumlah soal harus di antara 5, 10, dan 20';
		}

		return !isset($errors) || !count($errors);
	}

	public function post()
	{
		do {
			$this->getAuth();

			if(! $this->postValidation($errors) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}

			$post = $this->request->post();

			$quiz = Quiz::create([
				'user_id' => $this->user->id,
				'mata_pelajaran_id' => $this->mataPelajaran->id,
				'title' => $post['title'],
				'type' => $post['type'],
				'total_questions' => $post['total_questions'],
			]);
			
			Question::insert((function() use( $quiz ) {
				$questions = [];
				for( $i = 1; $i <= $quiz->total_questions; $i++ ) {
					$questions []= [
						'quiz_id' => $quiz->id,
						'type' => $quiz->type,
						'no' => $i,
					];
				}
				return $questions;
			})());

			$this->data = [
				'status' => true,
			];
		} while(0);

		return response($this->data, $this->code);
	}

	public function putValidation( ?array &$errors = [] )
	{
		$post = $this->request->post();

		if(! isset($post['quiz_id']) ) {
			$errors['quiz_id'] = 'Kolom harus terisi';
		} else
		if(! ($this->quiz = Quiz::where('id', '=', $post['quiz_id'])->first()) ) {
			$errors['quiz_id'] = 'Kuis tidak ditemukan';	
		}
		
		if(! isset($post['put_title']) ) {
			$errors['put_title'] = 'Kolom harus terisi';
		} else
		if( ($len = strlen($post['put_title'])) && ($len < 5 || $len > 35) ) {
			$errors['put_title'] = 'Isi dengan 5-35 karakter';;
		}

		if(! isset($post['put_subject_id']) ) {
			$errors['put_subject_id'] = 'Kolom harus diplih';
		} else
		if(! is_numeric($post['put_subject_id']) ) {
			$errors['put_subject_id'] = 'Kolom harus berupa numerik';
		} else
		if( (int)$post['put_subject_id'] < 1 ) {
			$errors['put_subject_id'] = 'Data tidak ditemukan';
		} else
		if( (int)$post['put_subject_id'] < 1 ) {
			$errors['put_subject_id'] = 'Data tidak ditemukan';
		} else
		if(! ($this->mataPelajaran = MataPelajaran::where('id', '=', $post['put_subject_id'])->first()) ) {
			$errors['put_subject_id'] = 'Data tidak ditemukan';	
		}

		return !isset($errors) || !count($errors);
	}

	public function put()
	{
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

			// dd($this->request->post('put_subject_id'), $this->mataPelajaran->id);
			$this->quiz->mata_pelajaran_id = $this->mataPelajaran->id;
			$this->quiz->title = $this->request->post('put_title');
			$this->quiz->save();

			$this->data = [
				'status' => true,
			];
		} while(0);

		return response($this->data, $this->code);	
	}
	
	public function deleteValidation( ?array &$errors = [] )
	{
		$post = $this->request->post();

		if(! isset($post['quiz_id']) ) {
			$errors['quiz_id'] = 'Kolom id harus terisi';
		} else
		if(! ($this->quiz = Quiz::Where('id', '=', $post['quiz_id'])->first()) ) {
			$errors['quiz_id'] = 'Kuis tidak ditemukan';	
		}

		return !isset($errors) || !count($errors);
	}

	public function delete()
	{
		do {
			$this->getAuth();

			if(! $this->deleteValidation($errors) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}

			$this->quiz->delete();

			$this->data = [
				'status' => true,
			];
		} while(0);

		return response($this->data, $this->code);	
	}
}