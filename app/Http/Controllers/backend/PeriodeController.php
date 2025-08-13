<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\PeriodePelajaran;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class PeriodeController extends Controller
{
    public function index()
    {
        $periodePelajarans = PeriodePelajaran::with(['guru', 'siswa', 'kelas', 'mataPelajaran'])->get();
        return view('backend.pages.periode.index', compact('periodePelajarans'));
    }

    public function create()
    {
        $gurus = Guru::all();
        $siswa = Siswa::all();
        $kelas = Kelas::all();
        $mataPelajaran = MataPelajaran::all();

        return view('backend.pages.periode.create', compact('gurus', 'siswa', 'kelas', 'mataPelajaran'));
    }

    public function store(Request $request)
    {
        // Validasi inputan
        // dd($request->all());
        $request->validate([
            'tahun_ajaran' => 'required|string',
            'guru_id' => 'required|exists:guru,id',
            'kelas_id' => 'required|exists:kelas,id',
            'status' => 'required|in:aktif,nonaktif',
            'mata_pelajaran_id' => 'required|array', // Pastikan ini adalah array
            'mata_pelajaran_id.*' => 'exists:mata_pelajaran,id', // Validasi setiap mata pelajaran
            'siswa_id' => 'required|array', // Pastikan ini adalah array
            'siswa_id.*' => 'exists:siswa,id', // Validasi setiap siswa
        ]);

        // Simpan periode pelajaran
        Log::info('Data akan disimpan', $request->all());

            $periodePelajaran = PeriodePelajaran::create([
            'tahun_ajaran' => $request->tahun_ajaran,
            'guru_id' => $request->guru_id,
            'kelas_id' => $request->kelas_id,
            'status' => $request->status,
        ]);


        Log::info('Periode dibuat dengan ID: ' . $periodePelajaran->id);

        $periodePelajaran->mataPelajaran()->sync($request->mata_pelajaran_id);
        Log::info('Relasi mata pelajaran disimpan');

        $periodePelajaran->siswa()->sync($request->siswa_id);
        Log::info('Relasi siswa disimpan');
        // sync() untuk menghubungkan dengan tabel pivot

        return redirect()->route('periode.index')->with('success', 'Periode Pelajaran berhasil ditambahkan');
    }


    public function show(PeriodePelajaran $periode)
    {
        // Pastikan eager loading relasi yang dibutuhkan
        $periode->load(['guru', 'kelas', 'siswa', 'mataPelajaran']);

        return view('backend.pages.periode.show', [
            'periodepelajaran' => $periode, // match dengan yang digunakan di view
        ]);
    }

    public function edit(PeriodePelajaran $periode)
    {
        $gurus = Guru::all();
        $siswa = Siswa::all();
        $kelas = Kelas::all();
        $mataPelajaran = MataPelajaran::all();

        return view('backend.pages.periode.edit', [
            'periodepelajaran' => $periode, // alias untuk dipakai di view
            'gurus' => $gurus,
            'siswa' => $siswa,
            'kelas' => $kelas,
            'mataPelajaran' => $mataPelajaran
        ]);
    }


    public function update(Request $request, PeriodePelajaran $periode)
    {
        $request->validate([
            'tahun_ajaran' => 'required|string',
            'guru_id' => 'required|exists:guru,id',
            'kelas_id' => 'required|exists:kelas,id',
            'status' => 'required|in:aktif,nonaktif',
            'mata_pelajaran_id' => 'required|array',
            'mata_pelajaran_id.*' => 'exists:mata_pelajaran,id',
            'siswa_id' => 'required|array',
            'siswa_id.*' => 'exists:siswa,id',
        ]);

        // Update data utama
        $periode->update([
            'tahun_ajaran' => $request->tahun_ajaran,
            'guru_id' => $request->guru_id,
            'kelas_id' => $request->kelas_id,
            'status' => $request->status,
        ]);

        // Sinkronkan relasi many-to-many
        $periode->mataPelajaran()->sync($request->mata_pelajaran_id);
        $periode->siswa()->sync($request->siswa_id);

        return redirect()->route('periode.index')->with('success', 'Periode Pelajaran berhasil diperbarui');
    }



    public function destroy(PeriodePelajaran $periode)
    {
        $periode->delete();
        return redirect()->route('periode.index')->with('success', 'Periode Pelajaran berhasil dihapus');
    }
}
