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
                                    <th><a href="?date={{ $today->subDays(2)->format('d-m-Y') }}">{{ $today->format('d M Y') }}</a></th>
                                    <th><a href="?date={{ $today->addDays(1)->format('d-m-Y') }}">{{ $today->format('d M Y') }}</a></th>
                                    <th class="b-active"><a href="?date={{ $today->addDays(1)->format('d-m-Y') }}">{{ $today->format('d M Y') }}</a></th>
                                    <th><a href="?date={{ $today->addDays(1)->format('d-m-Y') }}">{{ $today->format('d M Y') }}</a></th>
                                    <th><a href="?date={{ $today->addDays(1)->format('d-m-Y') }}">{{ $today->format('d M Y') }}</a></th>
                                </tr>
                                <tr>
                                    <td style="border-width: 0px; border-bottom-width: 1px; text-align: left;" class="t-head">Mata pelajaran</th>
                                    <td style="border-width: 0px; border-bottom-width: 1px; border-left-width: 1px; text-align: left;" class="t-head" colspan="4">Status kehadiran</th>
                                </tr>
                                @foreach( $classPresences as $classPresence )
                                @php
                                    $siswaLen -= 1;
                                @endphp
                                <tr style="border-width: 0px;">
                                    <td class="a{{ $subjectId === $classPresence->mataPelajaran->id ? ' b-active' : '' }}" style="border-width: 0px; @if( !$loop->last )border-bottom-width: 1px; @endif display: flex; justify-content: space-between;">
                                        <a href="/{{ $path }}?subject={{ $classPresence->mataPelajaran->id }}&date={{ $dateLocalToday }}&class={{ $kelasId }}&presence={{ $classPresence->id }}">{{ $classPresence->mataPelajaran->nama }}</a>
                                    </td>
                                    @php
                                    $studentPresence = StudentPresence::query()
                                        ->where('user_id', '=', $user->id)
                                        ->where('mata_pelajaran_id', '=', $classPresence->mataPelajaran->id)
                                        ->whereDate('created_at', '=', $dateToday)
                                        ->first();
                                    @endphp
                                    <td style="border-width: 0px; border-bottom-width: 1px; text-align: left;" colspan="4">{{ $studentPresence?->present ? 'Hadir' : 'Tidak hadir' }}</th>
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
