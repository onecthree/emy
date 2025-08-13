@extends('backend.layouts.app')
@section('title', 'Edit Periode Pelajaran')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Edit Periode Pelajaran</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Form Edit Periode Pelajaran</div>

                        <div class="card-body">
                            {{-- Tambahkan sebelum form --}}
                            {{-- <pre>{{ dd($periodepelajaran) }}</pre> --}}

                          <form method="POST" action="{{ route('tugas.update', ['tugas' => $tugas->id]) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="tahun_ajaran">Tahun Ajaran</label>
                                    <input type="text" class="form-control" name="tahun_ajaran"
                                        value="{{ old('tahun_ajaran', $periodepelajaran->tahun_ajaran) }}" required
                                        placeholder="Contoh: 2025-2026">
                                </div>

                                <div class="form-group">
                                    <label for="guru_id">Wali Kelas</label>
                                    <select class="form-control" name="guru_id" required>
                                        <option value="">-- Pilih Guru --</option>
                                        @foreach ($gurus as $guru)
                                            <option value="{{ $guru->id }}"
                                                {{ $guru->id == $periodepelajaran->guru_id ? 'selected' : '' }}>
                                                {{ $guru->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="kelas_id">Kelas</label>
                                    <select class="form-control" name="kelas_id" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach ($kelas as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $periodepelajaran->kelas_id ? 'selected' : '' }}>
                                                {{ $item->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <label for="mata_pelajaran_id">Mata Pelajaran</label>
                                <select name="mata_pelajaran_id[]" class="form-control" multiple>
                                    @foreach ($mataPelajaran as $mp)
                                        <option value="{{ $mp->id }}"
                                            {{ in_array($mp->id, $periodepelajaran->mataPelajaran->pluck('id')->toArray()) ? 'selected' : '' }}>
                                            {{ $mp->nama }}
                                        </option>
                                    @endforeach
                                </select>

                                <label for="siswa_id" class="mt-3">Siswa</label>
                                <select name="siswa_id[]" class="form-control" multiple>
                                    @foreach ($siswa as $s)
                                        <option value="{{ $s->id }}"
                                            {{ in_array($s->id, $periodepelajaran->siswa->pluck('id')->toArray()) ? 'selected' : '' }}>
                                            {{ $s->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-group mt-3">
                                    <label for="status">Status</label>
                                    <select class="form-control" name="status" required>
                                        <option value="aktif"
                                            {{ $periodepelajaran->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="nonaktif"
                                            {{ $periodepelajaran->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif
                                        </option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
