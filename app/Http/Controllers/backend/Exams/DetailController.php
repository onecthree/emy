<?php

namespace App\Http\Controllers\backend\Exams;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Exam;
use App\Models\ExamGuest;
use App\Enums\QuizType;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;

class DetailController extends Controller
{
	protected User $user;
	protected ?Exam $exam;
	protected int $code = 200;
	protected int $limit = 5;
	protected ?string $unique;
	protected array $data = [];

	protected function getPlaceholder()
	{
		$this->unique = $this->request->unique;
	}

	public function getValidation( ?array &$errors = [] ) 
	{	
		$this->exam = Exam::query()
			->where('unique', '=', $this->unique)
			->first();
		if(! $this->exam ) {
			$errors['unique'] = 'Tugas tidak ditemukan';
		}

		return !isset($errors) || !count($errors);
	}

	public function get()
	{	
		do {
			$this->getPlaceholder();
		
			if(! $this->getValidation($errors) ) {
				return redirect('/exams');
			}

		} while(0);

		$periodicKelas = $this->exam->periodicKelas($this->periodic->id);
		$siswas = $periodicKelas->siswas;
		$exam = $this->exam;
		$examGuests = (function() use( $exam, $siswas ) {
			// dump($exam->id, $siswas[0]->user->id);
			$tmp = [];
			foreach( $siswas as $siswa ) {
				$tmp []= ExamGuest::query()
					->where('exam_id', '=', $exam->id)
					->where('user_id', '=', $siswa->user->id)
					->first();
			}
			return $tmp;
		})();
		// dd($examGuests);
		return view('backend.pages.exams.detail', [
			'exam' => $this->exam,
			'siswas' => $siswas,
			'examGuests' => $examGuests,
		]);
	}

	// protected function getHtml()
	// {
	// 	$query =  $this->request->query();
	// 	if( !isset($query['page']) || !is_numeric($query['page']) ) {
	// 		return redirect('/exams?page=1');
	// 	}

    //     return view('backend.pages.exams', [
	// 		'page' => $query['page'],
	// 		'limit' => $this->limit,
    //     	'totalQuizMakers' => Exam::distinct('user_id')->count(),
    //     	'totalExams' => Exam::count(),
    //     ]);
	// }

	// protected function getJson()
	// {	
	// 	$query =  $this->request->query();
	// 	if( !isset($query['page']) || !is_numeric($query['page']) ) {
	// 		return redirect('/exams?page=1');
	// 	}

	// 	$limit = $this->limit;
	// 	$skip = (int)$query['page'];
	// 	$skip = $skip > 1 ? ($skip - 1) * $this->limit : 0;

	// 	$totalExams = Exam::count();
	// 	$exams = Exam::query()
    //         ->where('periodic_id', '=', $this->periodic->id)
	// 		->skip($skip)
	// 		->take($this->limit)
	// 		->get();

	// 	$examsArray = $exams->map(function( $row ) use( $skip, $limit ) {
	// 		return [
	// 			'id' => $row->id,
	// 			'maker' => $row->user->name,
	// 			'quiz_id' => $row->quiz->id,
	// 			'quiz_name' => $row->quiz->title,
	// 			'title' => $row->title ?? $row->quiz->title,
	// 			'class' => $row->kelas->readable(),
	// 			'total_filled_questions' => $row->totalFilledSiswas(),
	// 			'total_siswas' => $row->kelas->totalSiswas(),
	// 			'unique' => $row->started_at && !$row->finished_at ? $row->unique : null,
	// 			'status' => (function() use( $row ) {
	// 				if( $row->started_at && $row->finished_at ) {
	// 					return 'Telah selesai';
	// 				} else
	// 				if( $row->started_at && !$row->finished_at ) {
	// 					return 'Sedang ujian';
	// 				} else {
	// 					return 'Belum dimulai';
	// 				}
	// 			})(),
	// 		];
	// 	});

	// 	return response()->json([
	// 		'status' => true,
	// 		'data' => [
	// 			'total_exams' => $totalExams,
	// 			'exams' => $examsArray,
	// 		],
	// 	]);
	// }

	// public function get()
	// {
	// 	$this->getAuth();

	// 	switch( $this->request->header('content-type') ) {
	// 		case 'application/json':
	// 			return $this->getJson();
	// 		break;
	// 		default:
	// 			return $this->getHtml();
	// 		break;
	// 	}

	// 	return abort(404);
	// }

	// public function postValidation( ?array &$errors = [] )
	// {
	// 	$post = $this->request->post();
		
	// 	if( isset($post['title']) ) {
	// 		if( ($len = strlen($post['title'])) && ($len < 5 || $len > 55) ) {
	// 			$errors['title'] = 'Isi dengan 5-55 karakter';;
	// 		}
	// 	}

	// 	if(! isset($post['quiz_id']) ) {
	// 		$errors['quiz_id'] = 'Kolom harus terisi';
	// 	}

	// 	if(! isset($post['kelas_id']) ) {
	// 		$errors['kelas_id'] = 'Kolom harus terisi';
	// 	}

	// 	if(! isset($post['duration']) ) {
	// 		$errors['duration'] = 'Kolom harus terisi';
	// 	} else
	// 	if(! is_numeric($post['duration']) ) {
	// 		$errors['duration'] = 'Harus berupa numerik';
	// 	} else
	// 	if( (int)$post['duration'] < 1 ) {
	// 		$errors['duration'] = 'Harus lebih dari nol (0)';
	// 	}

	// 	return !isset($errors) || !count($errors);
	// }

	// public function post()
	// {
	// 	do {
	// 		$this->getAuth();

	// 		if(! $this->postValidation($errors) ) {
	// 			$this->code = 400;
	// 			$this->data = [
	// 				'status' => false,
	// 				'errors' => $errors,
	// 			];
	// 			break;
	// 		}

	// 		$post = $this->request->post();

	// 		$quiz = Exam::create([
	// 			'user_id' => $this->user->id,
	// 			'quiz_id' => $post['quiz_id'],
	// 			'kelas_id' => $post['kelas_id'],
	// 			'title' => $post['title'] ?? null,
	// 			'unique' => (string)\Str::uuid(),
	// 			'duration' => $post['duration'],
	// 		]);
			
	// 		Question::insert((function() use( $quiz ) {
	// 			$questions = [];
	// 			for( $i = 1; $i <= $quiz->total_questions; $i++ ) {
	// 				$questions []= [
	// 					'quiz_id' => $quiz->id,
	// 					'type' => $quiz->type,
	// 					'no' => $i,
	// 				];
	// 			}
	// 			return $questions;
	// 		})());

	// 		$this->data = [
	// 			'status' => true,
	// 		];
	// 	} while(0);

	// 	return response($this->data, $this->code);
	// }

	// public function putValidation( ?array &$errors = [], ?string &$mode = null )
	// {
	// 	$post = $this->request->post();

	// 	if(! isset($post['exam_id']) ) {
	// 		$errors['exam_id'] = 'Kolom harus terisi';
	// 	} else
	// 	if(! ($this->exam = Exam::where('id', '=', $post['exam_id'])->first()) ) {
	// 		$errors['exam_id'] = 'Kuis tidak ditemukan';	
	// 	}

	// 	if( isset($post['started_at']) && $post['started_at'] === '1' ) {
	// 		$mode = 'started_at';
	// 		goto end_validation;
	// 	} else
	// 	if( isset($post['finished_at']) && $post['finished_at'] === '1' ) {
	// 		$mode = 'finished_at';
	// 		goto end_validation;
	// 	}
		
	// 	// if(! isset($post['put_title']) ) {
	// 	// 	$errors['put_title'] = 'Kolom harus terisi';
	// 	// } else
	// 	// if( ($len = strlen($post['put_title'])) && ($len < 5 || $len > 35) ) {
	// 	// 	$errors['put_title'] = 'Isi dengan 5-35 karakter';;
	// 	// }

	// 	end_validation:
	// 	return !isset($errors) || !count($errors);
	// }

	// public function put()
	// {
	// 	do {
	// 		$this->getAuth();

	// 		if(! $this->putValidation($errors, $mode) ) {
	// 			$this->code = 400;
	// 			$this->data = [
	// 				'status' => false,
	// 				'errors' => $errors,
	// 			];
	// 			break;
	// 		}

	// 		if( isset($mode) && $mode ) {
	// 			switch( $mode ) {
	// 				case 'started_at':
	// 					$this->exam->started_at = new \DateTime('now');
	// 				break;
	// 				case 'finished_at':
	// 					$this->exam->finished_at = new \DateTime('now');
	// 				break;
	// 			}
	// 			$this->exam->save();
	// 		} else {
	// 			// $this->exam->title = $this->request->post('put_title');
	// 			// $this->exam->save();
	// 		}

	// 		$this->data = [
	// 			'status' => true,
	// 		];
	// 	} while(0);

	// 	return response($this->data, $this->code);	
	// }
	
	// public function deleteValidation( ?array &$errors = [] )
	// {
	// 	$post = $this->request->post();

	// 	if(! isset($post['exam_id']) ) {
	// 		$errors['exam_id'] = 'Kolom id harus terisi';
	// 	} else
	// 	if(! ($this->exam = Exam::Where('id', '=', $post['exam_id'])->first()) ) {
	// 		$errors['exam_id'] = 'Ujian tidak ditemukan';	
	// 	}

	// 	return !isset($errors) || !count($errors);
	// }

	// public function delete()
	// {
	// 	do {
	// 		$this->getAuth();

	// 		if(! $this->deleteValidation($errors) ) {
	// 			$this->code = 400;
	// 			$this->data = [
	// 				'status' => false,
	// 				'errors' => $errors,
	// 			];
	// 			break;
	// 		}

	// 		$this->exam->delete();

	// 		$this->data = [
	// 			'status' => true,
	// 		];
	// 	} while(0);

	// 	return response($this->data, $this->code);	
	// }
}