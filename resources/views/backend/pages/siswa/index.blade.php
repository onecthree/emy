@extends('backend.layouts.app')
@section('title')
    Dashboard | Siswa
@endsection
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Daftar Siswa</h3>
        </div>
        <div class="page-content">
            <div class="row justify-content-center">
                <div class="col-md-20">
                    <div class="card">
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            <form action="{{ route('siswa.import') }}" method="POST" enctype="multipart/form-data"
                                class="mb-3">
                                @csrf
                                <div class="row g-2">
                                    <div class="col-auto">
                                        <input type="file" name="file" class="form-control" required>
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-success" type="submit">Import Excel</button>
                                    </div>
                                </div>
                            </form>

                            <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">Tambah Siswa</a>

                          <table id="siswa-table" class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nisn</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Kelas</th>
                                        {{-- <th>Jenjang</th> --}}
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($siswas as $siswa)
                                        <tr>
                                            <td>{{ $loop->iteration}}</td>
                                            <td>{{ $siswa->nisn }}</td>
                                            <td>{{ $siswa->nama }}</td>
                                            <td>{{ $siswa->user->email }}</td>
                                            <td>{{ $siswa->jenis_kelamin }}</td>
                                            <td>{{ $siswa->tanggal_lahir }}</td>
                                            <td>{{ $siswa->kelas->nama ?? 'Tidak Ada Kelas' }}</td>
                                            <!-- Menampilkan nama kelas -->
                                            {{-- <td>{{ $siswa->jenjang }}</td> --}}
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="{{ route('siswa.show', $siswa->id) }}"
                                                            class="dropdown-item text-primary"><i class="bi bi-file-earmark-bar-graph"></i>&nbsp; Detail</a></li>
                                                        <li><a href="{{ route('siswa.edit', $siswa->id) }}"
                                                            class="dropdown-item text-info"><i class="bi bi-pencil-square"></i>&nbsp; Edit</a></li>
                                                        <li><a href="{{ route('scores', $siswa->id) }}"
                                                            class="dropdown-item text-secondary"><i class="bi bi-card-checklist"></i>&nbsp; Daftar Nilai</a></li>
                                                        <li><form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST"
                                                            style="display: inline-block;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger"
                                                                onclick="return confirm('Are you sure you want to delete this item?')"><i class="bi bi-trash"></i>&nbsp; Delete</button>
                                                        </form></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            {{-- {{ $siswas->links() }} --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#siswa-table').DataTable();
    });
</script>
@endpush
