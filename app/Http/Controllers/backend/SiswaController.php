<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use App\Imports\SiswaImport;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::latest()
            ->where('periodic_id', '=', $this->periodic?->id ?? 0)
            ->get();

        return view('backend.pages.siswa.index', compact('siswas'));
    }


    public function create()
    {
        $kelas = Kelas::all();
        return view('backend.pages.siswa.create', compact('kelas'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        $import = new SiswaImport;
        Excel::import($import, $request->file('file'));

        // Cek jika ada NISN yang gagal
        if (!empty($import->duplicateNisn)) {
            return redirect()->route('siswa.index')->with('error', 'Beberapa NISN sudah terdaftar: ' . implode(', ', $import->duplicateNisn) . '. Silakan input ulang NISN tersebut.');
        }

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diimpor!');
    }


    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            // 'jenjang' => 'required|in:SMP,SMA',
            'kelas_id' => 'required|exists:kelas,id', // Validasi kelas_id
            'email' => 'required|unique:users,email',
            'password' => 'required',
            'confirm_password' => 'required|same:password',
        ]);

        $post = $request->post();

        $user = User::create([
            'name' => $post['nama'],
            'username' => $post['email'],
            'email' => $post['email'],
            'email_verified_at' => new \DateTime('now'),
            'password' => $post['password'],
            'no_hp' => $post['no_hp'],
            // 'role' => 'Murid' // Default value
        ]);

        Siswa::create([
            'user_id' => $user->id,
            ...$post,
        ]);

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa created successfully.');
    }



 public function edit(Siswa $siswa)
{
    // Ambil semua kelas tanpa filter periodic
    $kelas = Kelas::all();

    return view('backend.pages.siswa.edit', compact('siswa', 'kelas'));
}


    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            // 'jenjang' => 'required|in:SMP,SMA',
            'kelas_id' => 'required|exists:kelas,id', // Validasi kelas_id
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa updated successfully');
    }

    public function show(Siswa $siswa)
    {
        return view('backend.pages.siswa.show', compact('siswa'));
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa deleted successfully');
    }
}
