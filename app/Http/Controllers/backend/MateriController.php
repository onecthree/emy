<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MateriController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'Murid') {
            // Ambil materi hanya sesuai kelas murid
            $materis = Materi::with('kelas')
                ->where('kelas_id', $user->kelas_id)
                ->latest()
                ->get();
        } else {
            // Untuk admin/guru dan lainnya, tampilkan semua
            $materis = Materi::with('kelas')->latest()->get();
        }

        return view('backend.pages.materi.index', compact('materis'));
    }


    public function create()
    {
        $kelas = Kelas::all();
        return view('backend.pages.materi.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kelas_id' => 'required|exists:kelas,id',
            'file' => 'required|mimes:pdf,doc,docx,xls,xlsx,mp4,avi,mov,mkv|max:20480' // Maksimal 20MB
        ]);

        $fileName = time() . '_' . $request->file('file')->getClientOriginalName();
        $request->file('file')->move(public_path('uploads/materi'), $fileName);

        Materi::create([
            'tanggal' => $request->tanggal,
            'kelas_id' => $request->kelas_id,
            'file' => 'uploads/materi/' . $fileName
        ]);

        return redirect()->route('materi.index')->with('success', 'Materi berhasil ditambahkan.');
    }
    public function edit(Materi $materi)
    {
        //   dd($materi);
        $kelas = Kelas::all();
        return view('backend.pages.materi.edit', compact('materi', 'kelas'));
    }

    public function update(Request $request, Materi $materi)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kelas_id' => 'required|exists:kelas,id',
            'file' => 'required|mimes:pdf,doc,docx,xls,xlsx,mp4,avi,mov,mkv|max:20480' // Maksimal 20MB
        ]);

        $data = [
            'tanggal' => $request->tanggal,
            'kelas_id' => $request->kelas_id,
        ];

        // Jika file baru diunggah, hapus yang lama dan simpan yang baru
        if ($request->hasFile('file')) {
            if (file_exists(public_path($materi->file))) {
                unlink(public_path($materi->file));
            }

            $fileName = time() . '_' . $request->file('file')->getClientOriginalName();
            $request->file('file')->move(public_path('uploads/materi'), $fileName);
            $data['file'] = 'uploads/materi/' . $fileName;
        }

        $materi->update($data);

        return redirect()->route('materi.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $materi)
    {
        if (file_exists(public_path($materi->file))) {
            unlink(public_path($materi->file));
        }
        $materi->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }
}
