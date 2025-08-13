@extends('backend.layouts.app')
@section('title', 'Daftar Pengumuman')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h4><strong>Daftar Pengumuman</strong></h4>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Daftar Pengumuman</div>

                        <div class="card-body">

                            @if (session('success'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('success') }}
                                </div>
                            @endif
                            @auth
                                @if (Auth::user()->role != 'siswa' && Auth::user()->role != 'guru')
                                    <a href="{{ route('pengumuman.create') }}" class="btn btn-primary mb-3">Tambah
                                        Pengumuman</a>
                                @endif

                            @endauth


                            <div class="list-group">
                                @forelse ($pengumuman as $item)
                                    <div class="list-group-item list-group-item-action mb-2 shadow-sm">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">
                                                {!! Str::limit($item->isi, 100) !!}
                                            </h6>
                                            <small>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</small>
                                        </div>
                                        @if ($item->file)
                                            <small><a href="{{ asset('storage/' . $item->file) }}" target="_blank">Lihat
                                                    File</a></small>
                                        @endif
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
                                    </div>
                                @empty
                                    <div class="alert alert-warning">Tidak ada pengumuman.</div>
                                @endforelse
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
