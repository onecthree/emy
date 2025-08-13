@extends('backend.layouts.app')
@section('title', 'Detail Pengumuman')
@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Detail Pengumuman</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Detail Pengumuman</div>

                        <div class="card-body">
                            <div class="form-group">
                                <label for="tanggal">Tanggal</label>
                                <input type="text" class="form-control" id="tanggal" name="tanggal"
                                    value="{{ $pengumuman->tanggal }}" readonly>
                            </div>

                            <div class="form-group">
                                <label for="isi">Isi Pengumuman</label>
                                <textarea class="form-control" id="isi" name="isi" rows="4" readonly>{{ $pengumuman->isi }}</textarea>
                            </div>

                            @if ($pengumuman->file)
                                <div class="form-group">
                                    <label for="file">File</label>
                                    <br>
                                    <a href="{{ asset('storage/' . $pengumuman->file) }}" target="_blank" class="btn btn-secondary">
                                        Lihat File
                                    </a>
                                </div>
                            @endif

                            <a href="{{ route('pengumuman.edit', $pengumuman) }}" class="btn btn-primary">Edit</a>
                            <form action="{{ route('pengumuman.destroy', $pengumuman) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?')">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
