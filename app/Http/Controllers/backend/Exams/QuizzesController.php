<?php

namespace App\Http\Controllers\backend\Exams;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Question;
use App\Enums\QuizType;
use Illuminate\Http\Request;

class QuizzesController extends Controller
{
	protected User $user;
	protected int $code = 200;
	protected int $limit = 1;
	protected array $data = [];

	public function __construct(
		protected Request $request,
	)
	{
		// TODO
	}



	public function getValidation( ?array &$errors = [] )
	{
		$query = $this->request->query();

		do {
			if( isset($query['search']) ) {
				break;
			}

			if(! isset($query['page']) ) {
				$errors['page'] = 'Kolom `page` harus terisi';
			} else
			if(! is_numeric($query['page']) ) {
				$errors['page'] = 'Kolom `page` harus berupa numerik';
			} else
			if( (int)$query['page'] < 1 ) {
				$errors['page'] = 'Kolom `page` harus lebih dari nol (0)';
			}

		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function get()
	{
		do {
			if(! $this->getValidation($errors) ) {
				$this->code = 200;
				$this->data = [
					'status' => false,
					'errors' => $errors,
					'results' => [],
				];
				break;
			}

			$quizzes = [];
			$more = false;
			if( ($query = $this->request->query('search')) ) {
				$quizzes = Quiz::query()
					->selectRaw('quizzes.id, quizzes.title as text')
					->join('mata_pelajaran',
						'mata_pelajaran.id', '=', 'quizzes.mata_pelajaran_id')
					->where('title', 'LIKE', "%{$query}%")
					->orWhere('mata_pelajaran.nama', 'LIKE', "%{$query}%")
					->limit(5)
					->get();
			} else 
			if( ($page = $this->request->query('page')) ){
				$quizzes = Quiz::query()
					->selectRaw('id, title as text')
					->skip( $page > 1 ? ($page - 1) * $this->limit : 0)
					->limit($this->limit)
					->get();

				$leftover = Quiz::query()->orderBy('id', 'desc')->first();
				if( $quizzes->last()->id < $leftover->id ) {
					$more = true;
				}
			}

			$this->data = [
				'status' => true,
				'results' => $quizzes,
				'pagination' => [
					'more' => $more,
 				],
			];
		} while(0);

		return response($this->data, $this->code);
	}
}