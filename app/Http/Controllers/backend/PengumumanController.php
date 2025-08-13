<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::orderBy('created_at', 'desc')->get();

        return view('backend.pages.pengumuman.index', compact('pengumuman'));
    }


    public function create()
    {
        return view('backend.pages.pengumuman.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'tanggal' => 'required|date',
            'isi' => 'required|string',
            'file' => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:2048',
        ]);

        $data = $request->only(['tanggal', 'isi']);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('pengumuman', 'public');
            $data['file'] = $path;
        }

        Pengumuman::create($data);


        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan');
    }

    public function show(Pengumuman $pengumuman)
    {
        return view('backend.pages.pengumuman.show', compact('pengumuman'));
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('backend.pages.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'isi' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:2048', // max 2MB
        ]);

        $data = $request->only(['tanggal', 'isi']);

        if ($request->hasFile('file')) {
            // Hapus file lama kalau ada
            if ($pengumuman->file && \Storage::exists('public/' . $pengumuman->file)) {
                \Storage::delete('public/' . $pengumuman->file);
            }

            // Simpan file baru
            $path = $request->file('file')->store('pengumuman', 'public');
            $data['file'] = $path;
        }

        $pengumuman->update($data);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui');
    }


    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus');
    }
}
