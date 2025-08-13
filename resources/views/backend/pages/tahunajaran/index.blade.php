@extends('backend.layouts.app')

@section('title', 'Tahun Ajaran')

@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Tahun Ajaran</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            Daftar Tahun Ajaran
                            <a href="{{ route('tahunajaran.create') }}" class="btn btn-primary float-right">Tambah Tahun Ajaran</a>
                        </div>

                        <div class="card-body">
                            @if ($tahunAjarans->isEmpty())
                                <p>Tidak ada data tahun ajaran.</p>
                            @else
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Tahun Ajaran</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($tahunAjarans as $tahunAjaran)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $tahunAjaran->tahun_ajaran }}</td>
                                                <td>
                                                    <a href="{{ route('tahunajaran.edit', $tahunAjaran) }}" class="btn btn-primary btn-sm">Edit</a>
                                                    <form action="{{ route('tahunajaran.destroy', $tahunAjaran) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus tahun ajaran ini?')">Hapus</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
