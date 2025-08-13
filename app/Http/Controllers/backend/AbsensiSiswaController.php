<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\AbsensiSiswa;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AbsensiSiswaController extends Controller
{

    public function index(Request $request)
    {
        $kelasId = $request->input('kelas_id'); // filter kelas
        $tanggal = $request->input('tanggal'); // filter tanggal spesifik (format: yyyy-mm-dd)
        $bulan = $request->input('bulan'); // filter bulan (format: yyyy-mm)

        $userId = Auth::id();

        // Ambil data guru berdasarkan user_id
        $guru = Guru::where('user_id', $userId)->first();

        if (!$guru) {
            return redirect()->back()->with('error', 'Data guru tidak ditemukan.');
        }

        $mataPelajaranId = $guru->mata_pelajaran_id;

        // Ambil daftar kelas untuk dropdown
        $kelasList = Kelas::all();

        $query = AbsensiSiswa::with(['siswa', 'kelas', 'mataPelajaran'])
            ->where('mata_pelajaran_id', $mataPelajaranId);

        if ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }

        if ($bulan) {
            // Filter bulan: ambil tahun dan bulan lalu filter tanggal berdasarkan itu
            $query->whereYear('tanggal', substr($bulan, 0, 4))
                ->whereMonth('tanggal', substr($bulan, 5, 2));
        }

        $absensiSiswa = $query->paginate(10)->appends($request->all());

        return view('backend.pages.absensi_siswa.index', compact('absensiSiswa', 'kelasList', 'kelasId', 'tanggal', 'bulan'));
    }


    // AbsensiSiswaController.php
    public function getSiswaByKelas($kelas_id)
    {
        $siswas = Siswa::where('kelas_id', $kelas_id)->get(['id', 'nama']);
        return response()->json($siswas);
    }

    public function create()
    {
        $guru = Auth::user()->guru;
        $siswas = Siswa::orderBy('nama')->get();
        $kelas = Kelas::all();
        // $mataPelajaran = MataPelajaran::where('status','Aktif')->orderBy('nama')->get();
        $mataPelajaran = MataPelajaran::where('id', $guru->mata_pelajaran_id)->get();
        $jenjang = ['SMP', 'SMA'];
        $today = now()->format('Y-m-d');

        return view('backend.pages.absensi_siswa.create', compact('siswas', 'jenjang', 'today', 'mataPelajaran', 'kelas'));
    }

    // AbsensiSiswaController.php

    public function store(Request $request)
    {

        $validated = $request->validate([
            'tanggal' => 'required|date',
            // 'jenjang' => 'required|in:SMP,SMA',
            'mata_pelajaran_id' => 'required',
            'absensi' => 'required|array',
            'absensi.*.siswa_id' => 'required|exists:siswa,id',
            'kelas_id' => 'required|exists:kelas,id',
            'absensi.*.kehadiran' => 'required|in:hadir,tidak_hadir,izin',
        ]);

        // Hapus absensi yang sudah ada untuk tanggal dan jenjang ini
        // AbsensiSiswa::where('tanggal', $validated['tanggal'])
        //             ->where('jenjang', $validated['jenjang'])
        //             ->delete();

        // Simpan absensi baru dan kirim notifikasi
        foreach ($validated['absensi'] as $absensi) {
            $status = AbsensiSiswa::create([
                'siswa_id' => $absensi['siswa_id'],
                'kelas_id' => $validated['kelas_id'],
                'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
                'tanggal' => $validated['tanggal'],
                'kehadiran' => $absensi['kehadiran'],
                // 'jenjang' => $validated['jenjang'],
            ]);

            // Kirim WhatsApp jika tidak hadir
            // if ($absensi['kehadiran'] === 'tidak_hadir') {
            $this->kirimNotifikasiTidakHadir(
                $absensi['siswa_id'],
                $validated['tanggal'],
                $absensi['kehadiran'],
                $validated['mata_pelajaran_id']
            );

            // }
        }

        return redirect()->route('absensi_siswa.index')
            ->with('success', 'Absensi berhasil disimpan');
    }

    protected function kirimNotifikasiTidakHadir($siswa_id, $tanggal, $kehadiran, $mata_pelajaran_id)
    {
        try {
            $siswa = Siswa::findOrFail($siswa_id);
            $mataPelajaran = MataPelajaran::find($mata_pelajaran_id);

            if (empty($siswa->no_hp)) {
                return;
            }

            $kehadiran = strtolower($kehadiran);
            if ($kehadiran == 'tidak_hadir') {
                $str = "tidak hadir";
            } else if ($kehadiran == 'izin') {
                $str = "izin";
            } else {
                $str = "hadir";
            }

            $formattedDate = \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM Y');
            $mapel = $mataPelajaran ? $mataPelajaran->nama : 'Mata Pelajaran Tidak Diketahui';

            $message = "Yth. Orang Tua/Wali dari {$siswa->nama}\n\n" .
                "Berdasarkan catatan kami, siswa tersebut *$str* pada mata pelajaran:\n" .
                "📘 $mapel\n" .
                "📅 Tanggal: {$formattedDate}\n\n";

                if ($str == "tidak hadir") {
                    $message .= "Mohon konfirmasi alasan ketidakhadiran melalui aplikasi atau hubungi pihak sekolah.\n\n";
                }

                $message .= "Salam,\n";

            $fonteeToken = env('FONTEE_API_TOKEN');
            $phoneNumber = $this->formatPhoneNumber($siswa->no_hp);

            $response = Http::withHeaders([
                'Authorization' => $fonteeToken,
            ])->post('https://api.fonnte.com/send', [
                'target' => $phoneNumber,
                'message' => $message,
            ]);

            \Log::info('Notifikasi tidak hadir dikirim', [
                'siswa_id' => $siswa_id,
                'phone' => $phoneNumber,
                'status' => $response->status(),
                'response' => $response->json(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Gagal mengirim notifikasi tidak hadir: ' . $e->getMessage());
        }
    }


    protected function formatPhoneNumber($phone)
    {
        // Format nomor HP untuk Fontee (contoh: 0812345678 -> 62812345678)
        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (substr($phone, 0, 1) === '0') {
            return '62' . substr($phone, 1);
        } elseif (substr($phone, 0, 2) !== '62') {
            return '62' . $phone;
        }

        return $phone;
    }

    public function edit($id)
    {
        $absensi_siswa = AbsensiSiswa::findOrFail($id);
        $siswas = Siswa::all();
        return view('backend.pages.absensi_siswa.edit', compact('absensi_siswa', 'siswas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required',
            'kehadiran' => 'required',
        ]);

        $absensi_siswa = AbsensiSiswa::findOrFail($id);
        $absensi_siswa->update($request->all());

        return redirect()->route('absensi_siswa.index')
            ->with('success', 'Absensi siswa berhasil diperbarui');
    }

    public function destroy($id)
    {
        $absensiSiswa = AbsensiSiswa::findOrFail($id);
        $absensiSiswa->delete();

        return redirect()->route('absensi_siswa.index')
            ->with('success', 'Absensi siswa berhasil dihapus');
    }
}
