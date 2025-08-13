<?php

namespace App\Http\Controllers\backend\Periodic;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Question;
use App\Models\Periodic;
use App\Enums\QuizType;
use Illuminate\Http\Request;

class NewController extends Controller
{
	protected User $user;
	protected int $code = 200;
	protected int $limit = 1;
	protected array $data = [];

	public function get()
	{
		do {

		} while(0);

		return view('backend.pages.periodic.new');
	}

	public function postValidation( ?array &$errors = [] )
	{
		$post = $this->request->post();

		do {
			if(! isset($post['from_year']) ) {
				$errors['from_year'] = 'Kolom harus terisi';
			} else
			if(! is_numeric($post['from_year']) ) {
				$errors['from_year'] = 'Format tidak didukung';
				
			} else
			if( (int)$post['from_year'] < 1 ) {
				$errors['from_year'] = 'Format tidak didukung';
			}

			if(! isset($post['to_year']) ) {
				$errors['to_year'] = 'Kolom harus terisi';
			} else
			if(! is_numeric($post['to_year']) ) {
				$errors['to_year'] = 'Format tidak didukung';
			} else
			if( (int)$post['to_year'] < 1 ) {
				$errors['to_year'] = 'Format tidak didukung';
			}

			if( empty($errors) && $post['from_year'] === $post['to_year'] ) {
				$errors['from_year'] = 'Tahun tidak boleh sama';
				$errors['to_year'] = 'Tahun tidak boleh sama';
			} else
			if( (int)$post['from_year'] > $post['to_year'] ) {
				$errors['from_year'] = '<b>Dari tahun</b> harus lebih kecil dari <b>Ke tahun</b>';
				$errors['to_year'] = '<b>Ke tahun</b> harus lebih besar dari <b>Dari tahun</b>';
			}

			$this->periodic = Periodic::query()
				->where('id', '=', $this->request->cookie('periodic') ?? 0)
				->first();
		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function post()
	{
		do {
			if(! $this->postValidation($errors) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}

			$post = $this->request->post();
			$periodic = Periodic::create([
				'from_year' => $post['from_year'],
				'to_year' => $post['to_year'],
			]);

			if( $this->periodic ) {
				$classes = Kelas::query()
					->where('periodic_id', '=', $this->periodic->id)
					->get();
				$students = Siswa::query()
					->where('periodic_id', '=', $this->periodic->id)
					->get();

 				$newClassIds = [];
				foreach( $classes as $class ) {
					$newClass = Kelas::create([...$class->toArray()]);
					$newClassIds[$class->id] = $newClass->id;
				}
				foreach( $students as $student ) {
					$data = [...$student->toArray()];
					$data['kelas_id'] = $newClassIds[$data['kelas_id']];
					Siswa::create($data);
				}
			}

			$this->data = [
				'status' => true,
			];
		} while(0);

		return response($this->data, $this->code)
			->cookie('periodic', $periodic->id ?? null);
	}
}