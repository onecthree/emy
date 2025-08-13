@extends('backend.layouts.app')
@section('title', 'Detail Profil')

@section('content')
<div id="main">
    <div class="page-heading">
        <h3>Detail Profil</h3>
    </div>

    <div class="page-content">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        Profil Lengkap
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>Foto Profil</th>
                                    <td>
                                        @if ($profile->foto)
                                            <img src="{{ asset('storage/' . $profile->foto) }}" alt="Foto Profil" style="max-width: 200px;">
                                        @else
                                            <span>-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Nama</th>
                                    <td>{{ $profile->user->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Telepon</th>
                                    <td>{{ $profile->telepon ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td>{{ $profile->tanggal_lahir ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Agama</th>
                                    <td>{{ $profile->agama ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>{{ $profile->jenis_kelamin ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $profile->alamat ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Orang Tua</th>
                                    <td>{{ $profile->nama_ortu ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat Orang Tua</th>
                                    <td>{{ $profile->alamat_ortu ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Telepon Orang Tua</th>
                                    <td>{{ $profile->telepon_ortu ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Status Akademik</th>
                                    <td>{{ $profile->status_akademik ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Dosen Wali</th>
                                    <td>{{ $profile->dosen_wali ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Dibuat Pada</th>
                                    <td>{{ $profile->created_at ? $profile->created_at->format('d-m-Y H:i') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Terakhir Diperbarui</th>
                                    <td>{{ $profile->updated_at ? $profile->updated_at->format('d-m-Y H:i') : '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <a href="{{ route('profile.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
