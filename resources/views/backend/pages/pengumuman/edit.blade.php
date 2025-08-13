@extends('backend.layouts.app')
@section('title', 'Edit Pengumuman')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Edit Pengumuman</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Edit Pengumuman</div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('pengumuman.update', $pengumuman) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="tanggal">Tanggal</label>
                                    <input type="date" class="form-control" id="tanggal" name="tanggal"
                                        value="{{ old('tanggal', $pengumuman->tanggal) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="isi">Isi Pengumuman</label>
                                    <textarea class="form-control" id="isi" name="isi" rows="4" required>{{ old('isi', $pengumuman->isi) }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="file">File (Opsional, kosongkan jika tidak diubah)</label>
                                    <input type="file" class="form-control" id="file" name="file">
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
