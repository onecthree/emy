<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10); // Ambil 10 data per halaman
        return view('backend.pages.users.index', compact('users'));
    }


    public function create()
    {
        $kelas = Kelas::all();
        return view('backend.pages.users.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|string',
            'status' => 'required|string',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $data = $request->only(['name', 'username', 'email', 'role', 'status', 'kelas_id']);

        $data['password'] = bcrypt($request->password);

        User::create($data);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function show(User $user)
    {
        return view('backend.pages.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $kelas = Kelas::all();
        return view('backend.pages.users.edit', compact('user', 'kelas'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|string',
            // 'status' => 'required|string',
            'password' => 'nullable|string|min:6|confirmed',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

       $data = $request->only(['name', 'username', 'email', 'role', 'status', 'kelas_id']);

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }
}
