@extends('backend.layouts.app')

@section('title', 'Edit Tahun Ajaran')

@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Edit Tahun Ajaran</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Edit Tahun Ajaran</div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('tahunajaran.update', $tahunAjaran->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="tahun_ajaran">Tahun Ajaran</label>
                                    <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" value="{{ $tahunAjaran->tahun_ajaran }}" required>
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
