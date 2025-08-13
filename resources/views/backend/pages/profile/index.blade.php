@extends('backend.layouts.app')
@section('title', 'Profil Saya')

@section('content')
    <div id="main">
        <div class="page-heading">
            <h3>Profil Saya</h3>
        </div>

        <div class="page-content">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">

                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Telepon</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Agama</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Alamat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($profile)
                                        <tr>
                                            <td>{{ $profile->user->name ?? '-' }}</td>
                                            <td>{{ $profile->telepon ?? '-' }}</td>
                                            <td>{{ $profile->tanggal_lahir ?? '-' }}</td>
                                            <td>{{ $profile->agama ?? '-' }}</td>
                                            <td>{{ $profile->jenis_kelamin ?? '-' }}</td>
                                            <td>{{ $profile->alamat ?? '-' }}</td>
                                            <td>
                                                <a href="{{ route('profile.edit', $profile->id) }}"
                                                    class="btn btn-warning btn-sm">Edit</a>
                                             <a href="{{ route('profile.show', $profile->id) }}" class="btn btn-info btn-sm">Detail</a>


                                            </td>
                                        </tr>
                                    @else
                                      @auth
                                        @if (Auth::user()->role != 'siswa' && Auth::user()->role != 'guru')
                                            <div class="mt-2">
                                                {{-- <a href="{{ route('pengumuman.show', $item) }}"
                                                    class="btn btn-info btn-sm">Detail</a> --}}
                                                <a href="{{ route('pengumuman.edit', $item) }}"
                                                    class="btn btn-primary btn-sm">Edit</a>
                                                <form action="{{ route('pengumuman.destroy', $item) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?')">Hapus</button>
                                                </form>
                                            </div>
                                        @endif
                                    @endauth
                                        <tr>
                                            <td colspan="7" class="text-center">
                                                Data profil belum lengkap.
                                                <a href="{{ route('profile.create') }}"
                                                    class="btn btn-primary btn-sm ms-3">Lengkapi Profil</a>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
