<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::all();
        return view('backend.pages.guru.index', compact('gurus'));
    }

    public function create()
    {
        $mataPelajarans = MataPelajaran::all();

        return view('backend.pages.guru.create', [
            'mataPelajarans' => $mataPelajarans,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            // 'mata_pelajaran_id' => 'required|string|max:255|exists:mata_pelajaran,id',
            // 'jenjang' => 'required|in:smp,sma',
            'password' => 'required|string|min:3,max:24',
            'password_confirm' => 'required|same:password',
        ]);

        $post = $request->post();
        $user = User::create([
            'name' => $post['nama'],
            'username' => $post['email'],
            'email' => $post['email'],
            'role' => 'guru',
            'password' => Hash::make($post['password']),
        ]);
        Guru::create([
            'user_id' => $user->id,
            // 'jenjang' => $post['jenjang'],
            // 'mata_pelajaran_id' => $post['mata_pelajaran_id'],
        ]);

        return redirect()->route('guru.index')->with('success', 'Guru berhasil ditambahkan');
    }

    public function show(Guru $guru)
    {
        return view('backend.pages.guru.show', compact('guru'));
    }

    public function edit(Guru $guru)
    {
        return view('backend.pages.guru.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            // 'mata_pelajaran' => 'required|string|max:255',
            'jenjang' => 'required|in:SMP,SMA',
        ]);

        $guru->update($request->all());

        return redirect()->route('guru.index')->with('success', 'Guru berhasil diperbarui');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();

        return redirect()->route('guru.index')->with('success', 'Guru berhasil dihapus');
    }
}
