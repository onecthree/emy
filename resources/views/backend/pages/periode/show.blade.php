@extends('backend.layouts.app')
@section('title', 'Detail Periode Pelajaran')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Detail Periode Pelajaran</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Detail Periode Pelajaran</div>

                        <div class="form-group">
                            <label for="tahun_ajaran" style="margin-left: 10px">Tahun Ajaran</label>
                            <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran"
                            style="margin-left: 10px" value="{{ $periodepelajaran->tahun_ajaran }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="guru" style="margin-left: 10px">Wali Kelas</label>
                            <input type="text" class="form-control" id="guru" name="guru"
                            style="margin-left: 10px" value="{{ $periodepelajaran->guru->nama ?? '-' }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="kelas" style="margin-left: 10px">Kelas</label>
                            <input type="text" class="form-control" id="kelas" name="kelas"
                            style="margin-left: 10px" value="{{ $periodepelajaran->kelas->nama ?? '-' }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="mata_pelajaran" style="margin-left: 10px">Mata Pelajaran (Total: {{ $periodepelajaran->mataPelajaran->count() }})</label>
                            <input type="text" class="form-control" id="mata_pelajaran" name="mata_pelajaran"
                            style="margin-left: 10px" value="{{ $periodepelajaran->mataPelajaran->pluck('nama')->implode(', ') ?? '-' }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="siswa" style="margin-left: 10px">Daftar Siswa (Total: {{ $periodepelajaran->siswa->count() }})</label>
                            <input type="text" class="form-control" id="siswa" name="siswa"
                            style="margin-left: 10px" value="{{ $periodepelajaran->siswa->pluck('nama')->implode(', ') ?? '-' }}" readonly>
                        </div>
                        <div class="form-group mt-3" style="margin-left: 10px">
                            <a href="{{ route('periode.index') }}" class="btn btn-secondary">← Kembali ke Daftar Periode</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
