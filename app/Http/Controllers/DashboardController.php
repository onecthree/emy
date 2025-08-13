<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MataPelajaran;
use App\Models\Guru;
use App\Models\Pengumuman;
use App\Models\Kelas;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $jumlahGuru = Guru::count();
        $jumlahSiswa = Siswa::count();
        $jumlahMapel = MataPelajaran::count();
        $jumlahKelas = Kelas::count(); // Kalau ada model Kelas

        $user_role = auth()->user()->role;

        // Ambil pengumuman terbaru, misal 5 saja
        $pengumuman = Pengumuman::orderBy('tanggal', 'desc')->take(5)->get();

        return view('backend.dashboard', compact('user_role', 'jumlahGuru', 'jumlahSiswa', 'jumlahMapel', 'jumlahKelas', 'pengumuman'));
    }
}
