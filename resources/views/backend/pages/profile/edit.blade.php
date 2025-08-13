@extends('backend.layouts.app')
@section('title', 'Edit Profil')
@section('content')
<div id="main">
    <div class="page-heading">
        <h3>Edit Profil</h3>
    </div>

    <div class="page-content">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Form Edit Profil</div>
                    <div class="card-body">
                        <form action="{{ route('profile.update', $profile->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- user_id hidden --}}
                            <input type="hidden" name="user_id" value="{{ $profile->user_id ?? Auth::id() }}">

                            <div class="mb-3">
                                <label for="telepon" class="form-label">Telepon</label>
                                <input type="text" name="telepon" id="telepon" class="form-control"
                                    value="{{ old('telepon', $profile->telepon) }}" placeholder="08123456789">
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                                    value="{{ old('tanggal_lahir', $profile->tanggal_lahir) }}">
                            </div>

                            <div class="mb-3">
                                <label for="agama" class="form-label">Agama</label>
                                <input type="text" name="agama" id="agama" class="form-control"
                                    value="{{ old('agama', $profile->agama) }}" placeholder="Islam, Kristen, Hindu, dll">
                            </div>

                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin', $profile->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin', $profile->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea name="alamat" id="alamat" class="form-control" rows="2">{{ old('alamat', $profile->alamat) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="nama_ortu" class="form-label">Nama Orang Tua</label>
                                <input type="text" name="nama_ortu" id="nama_ortu" class="form-control"
                                    value="{{ old('nama_ortu', $profile->nama_ortu) }}">
                            </div>

                            <div class="mb-3">
                                <label for="alamat_ortu" class="form-label">Alamat Orang Tua</label>
                                <textarea name="alamat_ortu" id="alamat_ortu" class="form-control" rows="2">{{ old('alamat_ortu', $profile->alamat_ortu) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="telepon_ortu" class="form-label">Telepon Orang Tua</label>
                                <input type="text" name="telepon_ortu" id="telepon_ortu" class="form-control"
                                    value="{{ old('telepon_ortu', $profile->telepon_ortu) }}">
                            </div>

                            <div class="mb-3">
                                <label for="status_akademik" class="form-label">Status Akademik</label>
                                <input type="text" name="status_akademik" id="status_akademik" class="form-control"
                                    value="{{ old('status_akademik', $profile->status_akademik) }}" placeholder="Aktif, Cuti, dll">
                            </div>

                            <div class="mb-3">
                                <label for="dosen_wali" class="form-label">Dosen Wali</label>
                                <input type="text" name="dosen_wali" id="dosen_wali" class="form-control"
                                    value="{{ old('dosen_wali', $profile->dosen_wali) }}">
                            </div>

                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Profil</label>
                                <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                                @if ($profile->foto)
                                    <img src="{{ asset('storage/' . $profile->foto) }}" alt="Foto Profil" class="mt-2" style="max-width: 150px;">
                                @endif
                            </div>

                            <button type="submit" class="btn btn-primary">Update Profil</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
