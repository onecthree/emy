<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\Guru;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{

    public function index()
    {
        $mataPelajarans = MataPelajaran::with('guru.user')->get();
        return view('backend.pages.mapel.index', compact('mataPelajarans'));
    }

    public function create()
    {
        $gurus = Guru::all();
        return view('backend.pages.mapel.create', compact('gurus'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Aktif,Nonaktif',
            // 'guru_id' => 'required|exists:guru,id', // aktifkan validasi guru
        ]);

        MataPelajaran::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
            // 'guru_id' => $request->guru_id, // simpan guru
        ]);

        return redirect()->route('mapel.index')->with('success', 'Mata Pelajaran berhasil ditambahkan');
    }


    public function show(MataPelajaran $mapel)
    {
        return view('backend.pages.mapel.show', compact('mapel'));
    }

    public function edit(MataPelajaran $mapel)
    {

      $gurus = Guru::with('user')->get(); // Benar: pakai jamak
      return view('backend.pages.mapel.edit', compact('mapel', 'gurus'));

    }


    public function update(Request $request, MataPelajaran $mapel)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Aktif,Nonaktif',
            'guru_id' => 'required|exists:guru,id',
        ]);

        $mapel->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
            'guru_id' => $request->guru_id,
        ]);

        return redirect()->route('mapel.index')->with('success', 'Mata Pelajaran berhasil diperbarui');
    }


    public function destroy(MataPelajaran $mapel)
    {
        $mapel->delete();

        return redirect()->route('mapel.index')->with('success', 'Mata Pelajaran berhasil dihapus');
    }
}
