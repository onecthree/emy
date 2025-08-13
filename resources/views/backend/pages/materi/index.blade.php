@extends('backend.layouts.app')
@section('title', 'Daftar Materi Pelajaran')

@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Daftar Materi Pelajaran</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Materi Pelajaran</div>

                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (auth()->user()->role == 'admin' || auth()->user()->role == 'guru')
                            <a href="{{ route('materi.create') }}" class="btn btn-primary mb-3">Tambah Materi</a>
                            @endif

                            <div class="row row-cols-1 row-cols-md-3 g-4">
                                @forelse ($materis as $materi)
                                    <div class="col">
                                        <div class="card shadow-sm h-100">
                                            <div class="card-header bg-primary text-white">
                                                <h5 class="card-title">{{ $materi->kelas->nama ?? 'Kelas Tidak Diketahui' }}</h5>
                                                <p class="card-text">{{ $materi->tanggal }}</p>
                                            </div>
                                            <div class="card-body">
                                                <h6 class="card-subtitle mb-2 text-muted mt-3">Materi Pelajaran</h6>
                                                <p class="card-text">
                                                    @if ($materi->file)
                                                        <a href="{{ asset($materi->file) }}" target="_blank" class="btn btn-info btn-sm mt-3">Lihat File</a>
                                                    @else
                                                        <span class="text-muted">Tidak ada file</span>
                                                    @endif
                                                </p>
                                            </div>
                                            <div class="card-footer text-muted">
                                                @if (auth()->user()->role === 'admin' || auth()->user()->role == 'Super Admin' || auth()->user()->role == "guru")
                                                    <a href="{{ route('materi.edit', $materi) }}" class="btn btn-warning btn-sm">Edit</a>
                                                    <form action="{{ route('materi.destroy', $materi) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus materi ini?')">Hapus</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <div class="alert alert-warning text-center" role="alert">
                                            Belum ada data materi pelajaran.
                                        </div>
                                    </div>
                                @endforelse
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        /* Styling untuk card agar lebih rapi */
        .card {
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 15px;
        }

        .card-body {
            padding: 20px;
            font-size: 14px;
        }

        .card-footer {
            background-color: #f8f9fa;
            text-align: center;
            padding: 10px;
        }

        /* Menambahkan sedikit margin di bawah setiap card */
        .card {
            margin-bottom: 20px;
        }

        /* Responsif untuk card */
        @media (max-width: 768px) {
            .card {
                margin-bottom: 15px;
            }
        }

        .btn-sm {
            font-size: 12px;
        }
    </style>
@endsection
