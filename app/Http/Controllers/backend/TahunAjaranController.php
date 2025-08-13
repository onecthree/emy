<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index()
    {
        // Ambil semua data Tahun Ajaran
        $tahunAjarans = TahunAjaran::all();

        // Kembalikan view dengan data tahun ajaran
        return view('backend.pages.tahunajaran.index', compact('tahunAjarans'));
    }

    public function create()
    {
        return view('backend.pages.tahunajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_ajaran' => 'required|string|max:255',
        ]);

        TahunAjaran::create($request->all());

        return redirect()->route('tahunajaran.index')->with('success', 'Tahun Ajaran berhasil ditambahkan');
    }

    public function edit(TahunAjaran $tahunAjaran)
    {
        return view('backend.pages.tahunajaran.edit', compact('tahunAjaran'));
    }


    public function update(Request $request, TahunAjaran $tahunajaran)
    {

        $request->validate([
            'tahun_ajaran' => 'required|string|max:255',
        ]);
        dd($request); // Cek apakah tahunajaran sudah sesuai

        $tahunajaran->update($request->all());
        dd($tahunAjarans);

        return redirect()->route('tahunajaran.index')->with('success', 'Tahun Ajaran berhasil diperbarui');
    }



    public function destroy(TahunAjaran $tahunAjaran)
    {
        $tahunAjaran->delete();

        return redirect()->route('tahunajaran.index')->with('success', 'Tahun Ajaran berhasil dihapus');
    }
}
