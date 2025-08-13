@php
    use App\Models\StudentPresence;
    $siswaLen = count($siswas);
@endphp
@extends('backend.layouts.app')
@section('title', 'Presensi Siswa')
@section('content')
<div class="modal" id="mataPelajaranModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Modal body text goes here.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>
    <style type="text/css">
        .table {
            border: 1px solid #000000;
            padding: .3rem;
        }

        .table th {
            text-align: center;
            border: 1px solid #000000;
        }

        .table td {
            border: 1px solid #000000;
        }

        .b-active {
            background: rgba(0, 0, 0, .15) !important;
        }

        .t-head {
            background: rgba(0, 0, 0, .10) !important;
        }
    </style>
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Presensi Siswa {{ $user->siswa->nama }}</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th style="text-align: left;">Mata pelajaran</th>
                                    <th style="text-align: left;">Total status kehadiran</th>
                                </tr>
                                @foreach( $mataPelajarans as $mataPelajaran )
                                <tr>
                                    <td>{{ $mataPelajaran->nama }}</td>
                                    @php
                                        $presented = StudentPresence::query()
                                            ->where('user_id', '=', $user->id)
                                            ->where('present', '=', 1)
                                            ->where('mata_pelajaran_id', '=', $mataPelajaran->id)
                                            ->count();
                                        $all = StudentPresence::query()
                                            ->where('user_id', '=', $user->id)
                                            ->where('mata_pelajaran_id', '=', $mataPelajaran->id)
                                            ->count();
                                    @endphp
                                    <td>{{ $presented }}/{{ $all }}</td>
                                </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        const mataPelajaran = {
            create: function() {
                $.ajax({
                    type: "post",
                    data: "_token={{ $csrfToken }}&kelas_id={{ $kelasId }}&subject_id={{ $subjectId }}&date={{ $date }}",
                    success: function( response ) {
                        window.location.href = `/{{ $path }}?${response.query}`;
                    },
                    error: function() {

                    },
                });
            },
        };
        const presence = {
            absent: function( id ) {
                $.ajax({
                    type: "put",
                    data: "_token={{ $csrfToken }}&present=0&presence=" + id,
                    success: function( response ) {
                        window.location.reload();
                    },
                    error: function() {

                    },
                });
            },
            present: function( id ) {
                $.ajax({
                    type: "put",
                    data: "_token={{ $csrfToken }}&present=1&presence=" + id,
                    success: function( response ) {
                        window.location.reload();
                    },
                    error: function() {

                    },
                });
            },
        };
        $(document).ready(function() {
            
        });
    </script>
@endsection
