@extends('backend.layouts.app')
@section('title', 'Tambah Absensi Siswa')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>
        <div class="page-content">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">Tambah Absensi Siswa</div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('absensi_siswa.store') }}" id="formAbsensi">
                                @csrf

                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <label for="tanggal" class="form-label">Tanggal</label>
                                        <input id="tanggal" type="date"
                                               class="form-control @error('tanggal') is-invalid @enderror"
                                               name="tanggal" value="{{ $today }}" required>
                                        @error('tanggal')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    {{-- <div class="col-md-4">
                                        <label for="jenjang" class="form-label">Jenjang</label>
                                        <select id="jenjang" class="form-control" name="jenjang" required>
                                            @foreach($jenjang as $j)
                                                <option value="{{ $j }}">{{ $j }}</option>
                                            @endforeach
                                        </select>
                                        @error('jenjang')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div> --}}
                                    <div class="col-md-4">
                                        <label for="kelas_id" class="form-label">Kelas</label>
                                        <select id="kelas_id" class="form-control" name="kelas_id" required>
                                            @foreach($kelas as $k)
                                                <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                            @endforeach
                                        </select>
                                        @error('kelas_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran</label>
                                        <select id="mata_pelajaran_id" class="form-control" name="mata_pelajaran_id" required>
                                            @foreach($mataPelajaran as $j)
                                                <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                            @endforeach
                                        </select>
                                        @error('mata_pelajaran_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="5%">No</th>
                                                <th>Nama Siswa</th>
                                                <th width="20%">Kehadiran</th>
                                            </tr>
                                        </thead>
                                       <tbody id="siswa-table-body">
    <tr>
        <td colspan="3" class="text-center">Silakan pilih kelas terlebih dahulu</td>
    </tr>
</tbody>

                                    </table>
                                </div>

                                <div class="form-group row mt-4">
                                    <div class="col-md-12 text-end">
                                        <button type="submit" class="btn btn-primary">Simpan Absensi</button>
                                        <a href="{{ route('absensi_siswa.index') }}" class="btn btn-secondary">Batal</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .table th, .table td {
            vertical-align: middle;
        }
        .form-control-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
    </style>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectKelas = document.getElementById('kelas_id');
    if (!selectKelas) return; // jika tidak ketemu, stop

    selectKelas.addEventListener('change', function () {
        let kelasId = this.value;

        fetch(`/get-siswa-by-kelas/${kelasId}`)
            .then(response => response.json())
            .then(data => {
                let tbody = '';
                data.forEach((siswa, index) => {
                    tbody += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${siswa.nama}</td>
                            <td>
                                <input type="hidden" name="absensi[${index}][siswa_id]" value="${siswa.id}">
                                <select name="absensi[${index}][kehadiran]" class="form-control form-control-sm">
                                    <option value="hadir">Hadir</option>
                                    <option value="tidak_hadir">Tidak Hadir</option>
                                    <option value="izin">Izin</option>
                                </select>
                            </td>
                        </tr>
                    `;
                });

                document.querySelector('table tbody').innerHTML = tbody;
            });
    });
});
</script>
