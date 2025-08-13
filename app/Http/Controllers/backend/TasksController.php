<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Exam;
use App\Models\ExamGuest;
use App\Models\Tugas;
use App\Models\Kelas;
use App\Models\TodoItem;
use App\Enums\QuizType;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TasksController extends Controller
{
    protected User $user;
    protected ?Exam $exam;
    protected int $code = 200;
    protected int $limit = 5;
    protected array $data = [];

    protected function getHtml()
    {
        $query =  $this->request->query();
        if (!isset($query['page']) || !is_numeric($query['page'])) {
            return redirect('/tasks?page=1');
        }

        return view('backend.pages.tasks', [
            'page' => $query['page'],
            'limit' => $this->limit,
            'totalExams' => Tugas::count(),
        ]);
    }

    protected function getJson()
    {
        $query = $this->request->query();
        if (!isset($query['page']) || !is_numeric($query['page'])) {
            return redirect('/tasks?page=1');
        }

        $limit = $this->limit;
        $page = (int)$query['page'];
        $skip = $page > 1 ? ($page - 1) * $limit : 0;

        // Dapatkan dulu ID tugas yang memenuhi kriteria
        $period = $this->user->periodicSiswa($this->periodic);
        $tugasIds = DB::table('tugas')
            ->where('kelas_id', $period->kelas_id)
            ->skip($skip)
            ->take($limit)
            ->pluck('id');

        // Ambil data tugas beserta todo items
        $tugas = Tugas::with(['kelas', 'todoItems'])
            ->whereIn('id', $tugasIds)
            ->orderBy('tanggal_pengiriman', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'tanggal_pembuatan' => $item->tanggal_pembuatan,
                    'tanggal_pengiriman' => $item->tanggal_pengiriman,
                    'file' => $item->file,
                    'file_link' => $item->file ? asset($item->file) : null,
                    'kelas_nama' => $item->kelas->nama ?? 'Kelas Tidak Diketahui',
                    'todo_items' => $item->todoItems->map(function ($todo) {
                        return [
                            'description' => $todo->description,
                            'completed' => (bool)$todo->completed
                        ];
                    })->toArray()
                ];
            });

        $totalTugas = DB::table('tugas')
            ->where('kelas_id', $period->kelas_id)
            ->count();

        return response()->json([
            'data' => $tugas,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $totalTugas,
            ],
        ]);
    }
    

    public function api()
    {
        $this->getAuth();
        $period = $this->user->periodicSiswa($this->periodic);
        if (!$period || !$period->kelas_id) {
            return response()->json(['data' => []]);
        }

        $tasks = Tugas::with(['kelas', 'todoItems'])
            ->where('kelas_id', $period->kelas_id)
            ->whereDate('tanggal_pengiriman', '>=', now())
            ->orderBy('tanggal_pengiriman')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'tanggal_pengiriman' => $item->tanggal_pengiriman,
                    'kelas_nama' => $item->kelas->nama ?? '-',
                    'todo_items' => $item->todoItems->map(function ($todo) {
                        return ['description' => $todo->description];
                    })->toArray(),
                ];
            });

        return response()->json(['data' => $tasks]);
    }

    public function get()
    {
        $this->getAuth();
        // dd($this->user->periodicSiswa($this->periodic)->kelas_id);
        switch ($this->request->header('content-type')) {
            case 'application/json':
                return $this->getJson();
                break;
            default:
                return $this->getHtml();
                break;
        }

        return abort(404);
    }
}
