<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $profile = $user->profile; // pastikan relasi 'profile' sudah ada di model User

        if (!$profile || !$profile->telepon || !$profile->tanggal_lahir || !$profile->alamat) {
            // Data penting tidak lengkap, arahkan ke halaman profil saya
            return view('backend.pages.profile.index', compact('profile'));
        }

        // Data lengkap, langsung tampilkan halaman detail
        return view('backend.pages.profile.show', compact('profile'));
    }


    // public function index()
    // {
    //     $user = Auth::user();
    //     // Cari profile berdasarkan user_id
    //     $profile = Profile::where('user_id', $user->id)->first();

    //     // Jika belum ada, $profile bisa null
    //     return view('backend.pages.profile.index', compact('user', 'profile'));
    // }

    public function create()
    {
        $user = Auth::user();
        $profile = $user->profile; // relasi one-to-one

        return view('backend.pages.profile.create', compact('profile'));
    }

    public function show($id)
    {
        $profile = Profile::find($id);

        if (!$profile) abort(404);

        return view('backend.pages.profile.show', compact('profile'));
    }


    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'alamat' => 'required|string',
            'telepon' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable|string',
            'jenis_kelamin' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_ortu' => 'nullable|string',
            'alamat_ortu' => 'nullable|string',
            'telepon_ortu' => 'nullable|string|max:20',
            'status_akademik' => 'nullable|string',
            'dosen_wali' => 'nullable|string',
        ]);

        $user = Auth::user();

        $data = $request->only([
            'alamat',
            'telepon',
            'tanggal_lahir',
            'agama',
            'jenis_kelamin',
            'nama_ortu',
            'alamat_ortu',
            'telepon_ortu',
            'status_akademik',
            'dosen_wali',
        ]);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('profil', 'public');
            $data['foto'] = $foto;
        }

        Profile::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return redirect()->route('profile.index')->with('success', 'Profil berhasil disimpan');
    }


    public function edit()
    {
        $user = Auth::user();
        $profile = $user->profile;

        return view('backend.pages.profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request, $profileId)
    {
        $data = $request->validate([
            'telepon' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable|string',
            'jenis_kelamin' => 'nullable|string',
            'alamat' => 'nullable|string',
            'nama_ortu' => 'nullable|string',
            'alamat_ortu' => 'nullable|string',
            'telepon_ortu' => 'nullable|string',
            'status_akademik' => 'nullable|string',
            'dosen_wali' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // validasi foto
        ]);
        // dd($data);

        $profile = Profile::findOrFail($profileId);

        // Jika ada file foto baru dikirim
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($profile->foto && Storage::exists('public/' . $profile->foto)) {
                Storage::delete('public/' . $profile->foto);
            }

            // Simpan foto baru
            $fotoPath = $request->file('foto')->store('profil', 'public');
            $data['foto'] = $fotoPath;
        }

        $profile->update($data);

        return redirect()->route('profile.index')->with('success', 'Profil berhasil disimpan');
    }


    public function destroy($id)
    {
        $profile = Profile::where('user_id', $id)->first();

        if ($profile) {
            // Hapus foto kalau ada
            if ($profile->foto && Storage::exists('public/' . $profile->foto)) {
                Storage::delete('public/' . $profile->foto);
            }

            $profile->delete();

            return redirect()->back()->with('success', 'Profil berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Profil tidak ditemukan');
    }
}
