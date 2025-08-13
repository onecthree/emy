@extends('backend.layouts.app')
@section('title', 'Tambah Periode Pelajaran')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Tambah Periode Pelajaran</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Form Periode Pelajaran</div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('periode.store') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="tahun_ajaran">Tahun Ajaran</label>
                                    <input type="text" class="form-control" name="tahun_ajaran" required
                                        placeholder="Contoh: 2025-2026">
                                </div>

                                <div class="form-group">
                                    <label for="guru_id">Wali Kelas</label>
                                    <select class="form-control" name="guru_id" required>
                                        <option value="">-- Pilih Guru --</option>
                                        @foreach ($gurus as $guru)
                                            <option value="{{ $guru->id }}">{{ $guru->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="kelas_id">Kelas</label>
                                    <select class="form-control" name="kelas_id" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach ($kelas as $item)
                                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <label>Mata Pelajaran</label>
                                <select name="mata_pelajaran_id[]" class="form-control" multiple>
                                    @foreach ($mataPelajaran as $mp)
                                        <option value="{{ $mp->id }}">{{ $mp->nama }}</option>
                                    @endforeach
                                </select>

                                <label class="mt-3">Siswa</label>
                                <select name="siswa_id[]" class="form-control" multiple>
                                    @foreach ($siswa as $s)
                                        <option value="{{ $s->id }}">{{ $s->nama }}</option>
                                    @endforeach
                                </select>

                                <div class="form-group mt-3">
                                    <label for="status">Status</label>
                                    <select class="form-control" name="status" required>
                                        <option value="">-- Pilih Status --</option>
                                        <option value="aktif">Aktif</option>
                                        <option value="nonaktif">Nonaktif</option>
                                    </select>
                                </div>


                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
