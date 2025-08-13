<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Kelas;
use App\Models\Question;
use App\Models\Periodic;
use App\Enums\QuizType;
use Illuminate\Http\Request;

class PeriodicController extends Controller
{
	protected User $user;
	// protected ?Periodic $periodic;
	protected int $code = 200;
	protected int $limit = 1;
	protected array $data = [];

	public function __construct(
		protected Request $request,
	)
	{
		// TODO
	}

	public function get()
	{
		do {

		} while(0);

		return view('backend.pages.periodic.new');
	}

	public function putValidation( ?array &$errors = [] )
	{
		$post = $this->request->post();

		do {
			if(! isset($post['periodic_id']) ) {
				$errors['periodic_id'] = 'Kolom harus terisi';
			} else
			if( (int)$post['periodic_id'] < 1 ) {
				$errors['periodic_id'] = 'Format tidak didukung';
			} else
			if(! ($this->periodic = Periodic::where('id', '=', $post['periodic_id'])
				->first()) ) {
				$errors['periodic_id'] = 'Periode tidak ditemukan';
			}
		} while(0);

		return !isset($errors) || !count($errors);
	}

	public function put()
	{
		do {
			if(! $this->putValidation($errors) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}

			$post = $this->request->post();
			$this->data = [
				'status' => true,
				'periodic' => $this->request->cookie('periodic'),
			];
		} while(0);

		return response($this->data, $this->code)
			->cookie('periodic', $post['periodic_id']);
	}
}