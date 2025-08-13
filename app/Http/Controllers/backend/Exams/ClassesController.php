<?php

namespace App\Http\Controllers\backend\Exams;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Kelas;
use App\Models\Question;
use App\Enums\QuizType;
use Illuminate\Http\Request;

class ClassesController extends Controller
{
	protected User $user;
	protected int $code = 200;
	protected int $limit = 1;
	protected array $data = [];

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

			$classes = [];
			$more = false;
			if( ($query = $this->request->query('search')) ) {
				$query = preg_replace('/kelas/i', '', $query);
				$query = trim($query);
				// dd($query);
				$classes = Kelas::query()
					->selectRaw('kelas.*')
					->join('jurusans',
						'jurusans.id', '=', 'kelas.jurusan_id')
            		->where('kelas.periodic_id', '=', $this->periodic->id)
            		->where(function( $db ) use( $query ) {
						$db
						->where('kelas.nama', 'LIKE', "%{$query}%")
						->orWhere('kelas.tingkat', 'LIKE', "%{$query}%")
						->orWhere('kelas.jenjang', 'LIKE', "%{$query}%")
						->orWhere('jurusans.nama', 'LIKE', "%{$query}%");
            		})
					->limit(5)
					->get()->map(function( $record ) {
						return [
							'id' => $record->id,
							'text' => "Kelas {$record->tingkat} {$record->jurusan->nama} ({$record->nama})",
						];
					});
			} else 
			if( ($page = $this->request->query('page')) ){
				$classes = Kelas::query()
					->selectRaw('kelas.*')
            		->where('kelas.periodic_id', '=', $this->periodic->id)
					->skip( $page > 1 ? ($page - 1) * $this->limit : 0)
					->limit($this->limit)
					->get()->map(function( $record ) {
						return [
							'id' => $record->id,
							'text' => "Kelas {$record->tingkat} {$record->jurusan->nama} ({$record->nama})",
						];
					});

				$leftover = Kelas::query()->orderBy('id', 'desc')->first();
				if( $classes->last()['id'] < $leftover->id ) {
					$more = true;
				}
			}

			$this->data = [
				'status' => true,
				'results' => $classes,
				'pagination' => [
					'more' => $more,
 				],
			];
		} while(0);

		return response($this->data, $this->code);
	}
}