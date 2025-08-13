@extends('backend.layouts.app')
@section('title', 'Edit Materi')

@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Edit Materi</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Form Edit Materi</div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('materi.update', $materi->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="form-group mb-3">
                                    <label for="tanggal">Tanggal</label>
                                    <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $materi->tanggal }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="kelas_id">Kelas</label>
                                    <select class="form-control" id="kelas_id" name="kelas_id" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach ($kelas as $k)
                                            <option value="{{ $k->id }}" {{ $materi->kelas_id == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="file">Ganti File Materi (Opsional)</label>
                                    <input type="file" class="form-control" id="file" name="file">
                                    <small class="text-muted">Abaikan jika tidak ingin mengganti file. Format: PDF, DOC, DOCX, XLS, XLSX (max 2MB)</small>
                                    <br>
                                    <a href="{{ asset($materi->file) }}" target="_blank">Lihat File Saat Ini</a>
                                </div>

                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('materi.index') }}" class="btn btn-secondary">Kembali</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
