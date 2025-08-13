<?php

namespace App\Http\Controllers\backend\Presences;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Exam;
use App\Models\ClassPresence;
use App\Models\Siswa;
use App\Models\StudentPresence;
use App\Enums\QuizType;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;

class StudentPresencesController extends Controller
{
	protected User $user;
	protected ?Exam $exam;
	protected ?int $siswaId = null;
	protected ?int $subjectId = null;
	protected ?int $presenceId = null;
	protected ?string $date = null;
	protected int $code = 200;
	protected int $limit = 5;
	protected array $data = [];

	protected function getPlaceholder()
	{
		$this->siswaId = $this->request->id;
		$this->subjectId = $this->request->query('subject');
		$this->date = $this->request->query('date');
		$this->presenceId = $this->request->query('presence');
	}

	protected function getHtml()
	{
		$dateLocalToday = \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y');

		$query =  $this->request->query();
		if( !isset($query['date']) ) {
			return redirect('/'.$this->request->path().'?date='.$dateLocalToday);
		}

		$today = \Carbon\Carbon::createFromFormat('d-m-Y', $query['date']);
		$dateToday = $today->toDateString();
		$totalSiswas = Siswa::query()
			->where('kelas_id', '=', $this->siswaId)
			->where('periodic_id', '=', $this->periodic->id)
			->count();
		$presence = ClassPresence::query()
				->whereDate('created_at', '=', $dateToday)
				->first();
		$siswas = StudentPresence::query()
			->where('kelas_id', '=', $this->siswaId)
			->where('mata_pelajaran_id', '=', $this->subjectId)
			->where('class_presence_id', '=', $presence->id)
			->get();

		// $totalPresentSiswas = StudentPresence::query()
		// 	->where('kelas_id', '=', $this->siswaId)
		// 	->where('mata_pelajaran_id', '=', $this->subjectId)
		// 	->where('class_presence_id', '=', $this->presenceId)
		// 	->where('present', '=', 1)
		// 	->count();

		$dateToday = $today->toDateString();
		$dateLocalToday = $today->format('Y-m-d');
		$classPresences = 
			ClassPresence::query()
				->whereDate('date', '=', $dateToday)
				->get();
		// dd($classPresences);

        return view('backend.pages.presences.student', [
        	'csrfToken' => csrf_token(),
        	'kelasId' => $this->siswaId,
        	'classPresences' => $classPresences,
        	// 'studentPresences' => $studentPresences,
        	'path' => $this->request->path(),
        	'dateLocalToday' => $dateLocalToday,
        	'dateToday' => $dateToday,
        	'user' => Siswa::where('id', '=', $this->siswaId)->first()->user,
        	'siswas' => $siswas,
        	'subjectId' => $this->subjectId,
        	'date' => $this->date,
        	'today' => $today,
        	'totalSiswas' => $totalSiswas,
        	// 'totalPresentSiswas' => $totalPresentSiswas,
        ]);
	}

	protected function getJson()
	{	
		$query =  $this->request->query();
		if( !isset($query['page']) || !is_numeric($query['page']) ) {
			return redirect('/exams?page=1');
		}

		$limit = $this->limit;
		$skip = (int)$query['page'];
		$skip = $skip > 1 ? ($skip - 1) * $this->limit : 0;

		$totalExams = Exam::query()
            ->where('periodic_id', '=', $this->periodic->id)
			->count();
		$exams = Exam::query()
            ->where('periodic_id', '=', $this->periodic->id)
			->skip($skip)
			->take($this->limit)
			->get();

		$examsArray = $exams->map(function( $row ) use( $skip, $limit ) {
			return [
				'id' => $row->id,
				'maker' => $row->user->name,
				'quiz_id' => $row->quiz->id,
				'quiz_name' => $row->quiz->title,
				'title' => $row->title ?? $row->quiz->title,
				'class' => $row->kelas->readable(),
				'type' => $row->quiz->typeable(),
				'total_filled_questions' => $row->totalFilledSiswas(),
				'total_siswas' => $row->kelas->totalSiswas(),
				'unique' => $row->started_at && !$row->finished_at ? $row->unique : null,
				'status' => (function() use( $row ) {
					if( $row->started_at && $row->finished_at ) {
						return 'Telah selesai';
					} else
					if( $row->started_at && !$row->finished_at ) {
						return 'Sedang berlangsung';
					} else {
						return 'Belum dimulai';
					}
				})(),
			];
		});

		return response()->json([
			'status' => true,
			'data' => [
				'total_exams' => $totalExams,
				'exams' => $examsArray,
			],
		]);
	}

	public function get()
	{
		$this->getAuth();
		$this->getPlaceholder();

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


			$today = \Carbon\Carbon::createFromFormat('d-m-Y', $post['date']);
			// $dateLocalToday = \Carbon\Carbon::now('Asia/Jakarta')->format('d-m-Y');
			$user = auth()->user();
			// dd($user->guru->mataPelajaran);
			$classPresence = ClassPresence::create([
				'kelas_id' => $post['kelas_id'],
				'mata_pelajaran_id' => $user->guru->mataPelajaran->id,
				'date' => $today->format('Y-m-d'),
			]);
			$mataPelajaranId = $user->guru->mataPelajaran->id;

			$users = User::query()
				->selectRaw('users.id, users.name')
				->where('role', '=', 'siswa')
				->join('siswa',
					'siswa.user_id', '=', 'users.id')
				->where('siswa.kelas_id', '=', $post['kelas_id'])
				->get();

			foreach( $users as $user ) {
				StudentPresence::create([
					'user_id' => $user->id,
					'kelas_id' => $post['kelas_id'],
					'mata_pelajaran_id' => $mataPelajaranId,
					'class_presence_id' => $classPresence->id,
				]);
			}

			$this->data = [
				'status' => true,
				'query' => "subject={$mataPelajaranId}&date={$today->format('d-m-Y')}&class={$post['kelas_id']}&presence={$classPresence->id}",
			];
		} while(0);

		return response($this->data, $this->code);
	}

	public function putValidation( ?array &$errors = [], ?string &$mode = null )
	{
		$post = $this->request->post();

		return !isset($errors) || !count($errors);
	}

	public function put()
	{
		do {
			$this->getAuth();

			if(! $this->putValidation($errors, $mode) ) {
				$this->code = 400;
				$this->data = [
					'status' => false,
					'errors' => $errors,
				];
				break;
			}

			$post = $this->request->post();
			StudentPresence::query()
				->where('id', '=', $post['presence'])
				->update([
					'present' => $post['present'],
				]);

			$this->data = [
				'status' => true,
			];
		} while(0);

		return response($this->data, $this->code);	
	}
	
	public function deleteValidation( ?array &$errors = [] )
	{
		$post = $this->request->post();

		if(! isset($post['exam_id']) ) {
			$errors['exam_id'] = 'Kolom id harus terisi';
		} else
		if(! ($this->exam = Exam::Where('id', '=', $post['exam_id'])->first()) ) {
			$errors['exam_id'] = 'Ujian tidak ditemukan';	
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

			$this->exam->delete();

			$this->data = [
				'status' => true,
			];
		} while(0);

		return response($this->data, $this->code);	
	}
}