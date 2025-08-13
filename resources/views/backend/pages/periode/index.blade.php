@extends('backend.layouts.app')
@section('title', 'Daftar Periode Pelajaran')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Daftar Periode Pelajaran</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Periode Pelajaran</div>

                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <a href="{{ route('periode.create') }}" class="btn btn-primary mb-3">Tambah Periode</a>

                            <div class="table-responsive">
                                <table id="periodeTable" class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Tahun Ajaran</th>
                                            <th>Wali Kelas</th>
                                            <th>Kelas</th>
                                            <th>Jumlah Mata Pelajaran</th>
                                            <th>Jumlah Siswa</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($periodePelajarans as $periode)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $periode->tahun_ajaran }}</td>
                                                <td>{{ $periode->guru->nama ?? '-' }}</td>
                                                <td>{{ $periode->kelas->nama ?? '-' }}</td>
                                                <td>{{ $periode->mataPelajaran->count() }}</td>
                                                <td>{{ $periode->siswa->count() }}</td>
                                                <td>{{ $periode->status }}</td>
                                                <td>
                                                    <a href="{{ route('periode.show', $periode) }}" class="btn btn-info btn-sm">Detail</a>
                                                    <a href="{{ route('periode.edit', $periode) }}" class="btn btn-warning btn-sm">Edit</a>
                                                    <form action="{{ route('periode.destroy', $periode) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">Belum ada data periode pelajaran.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{-- DataTables CDN --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>


    {{-- Inisialisasi DataTables --}}
    <script>
        $(document).ready(function () {
            $('#periodeTable').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
                },
                responsive: true
            });
        });
    </script>
@endsection
