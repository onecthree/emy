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
            <h3>Presensi Siswa {{ $kelas->readable() }}</h3>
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
                                    <td style="padding: 0px; position: relative;">
                                        <table class="table" style="padding: 0px; border-width: 0px">
                                            <tr class="t-head" style="border-width: 0px;">
                                                <th style="border-width: 0px; border-bottom-width: 1px; text-align: left;">Mata pelajaran</th>
                                            </tr>
                                            @php
                                                $allowAdd = true;
                                            @endphp
                                            @foreach( $classPresences as $classPresence )
                                            @php
                                                $allowAdd = false;
                                                if( $user->guru ) {
                                                    $allowAdd = !($classPresence->mataPelajaran->id === $user->guru?->mataPelajaran->id);   
                                                }
                                                $siswaLen -= 1;
                                            @endphp
                                            <tr style="border-width: 0px;">
                                                <td class="a{{ $subjectId === $classPresence->mataPelajaran->id ? ' b-active' : '' }}" style="border-width: 0px; border-bottom-width: 1px; display: flex; justify-content: space-between;">
                                                    <a href="/{{ $path }}?subject={{ $classPresence->mataPelajaran->id }}&date={{ $dateLocalToday }}&class={{ $kelasId }}&presence={{ $classPresence->id }}">{{ $classPresence->mataPelajaran->nama }}</a>
                                                    @php
                                                    $totalPresentSiswas = StudentPresence::query()
                                                        ->where('kelas_id', '=', $kelasId)
                                                        ->where('mata_pelajaran_id', '=', $classPresence->mataPelajaran->id)
                                                        ->where('class_presence_id', '=', $classPresence->id)
                                                        ->where('present', '=', 1)
                                                        ->count();
                                                    @endphp
                                                    <span>{{ $totalPresentSiswas }}/{{ $totalSiswas }}</span>
                                                </td>
                                            </tr>
                                            @endforeach
                                            @for( $i = 0; $i < $siswaLen; $i += 1 )
                                            <tr style="border-width: 0px;">
                                                <td style="border-width: 0px; border-bottom-width: 1px; display: flex; justify-content: space-between;">
                                                    &nbsp;
                                                </td>
                                            </tr>
                                            @endfor
                                            @if( $allowAdd )
                                            <tr style="border-width: 0px;" rowspan="3">
                                                <td style="border-width: 0px; border-bottom-width: 1px; display: flex; justify-content: space-between;">
                                                    <a href="javascript:void(0);" onclick="javascript:mataPelajaran.create();"><i class="bi bi-plus-circle-fill"></i> Tambah presensi</a>
                                                </td>
                                            </tr>
                                            @endif
                                        </table>
                                    </td>
                                    <td colspan="4" style="padding: 0px; vertical-align: text-top; position: relative;">
                                        <table class="table" style="border-width: 0px; padding: 0px; margin: 0px; position: absolute; width: 100%; top: 0;">
                                            <tr style="border-width: 0px;">
                                                <th class="t-head" style="border-width: 0px; border-bottom-width: 1px; border-right-width: 1px; text-align: left; width: 7%;">No.</th>
                                                <th class="t-head" style="border-width: 0px; border-bottom-width: 1px; border-right-width: 1px; text-align: left;">Nama siswa</th>
                                                <th class="t-head" style="border-width: 0px; border-bottom-width: 1px;">Status kehadiran</th>
                                            </tr>
                                            @forelse( $siswas as $siswa )
                                            <tr style="border-width: 0px;">
                                                <td style="border-width: 0px; border-bottom-width: 1px; border-right-width: 1px; text-align: left; font-weight: normal;">{{ $loop->index + 1 }}.</td>
                                                <td style="border-width: 0px; border-bottom-width: 1px; border-right-width: 1px; text-align: left; font-weight: normal;"><a href="/siswa">{{ $siswa->user->name }}</a></td>
                                                <td class="{{ $siswa->present ? 'text-primary' : 'text-danger' }}" style="cursor: pointer; border-width: 0px; border-bottom-width: 1px; text-align: center; font-weight: bold;">{!! $siswa->present ? '<span onclick="javascript:presence.absent('.$siswa->id.');">Hadir</span>' : '<span onclick="javascript:presence.present('.$siswa->id.');">Tidak hadir</span>' !!}</td>
                                            </tr>
                                            @empty
                                            <tr style="border-width: 0px;">
                                                <td colspan="3" style="border-width: 0px; border-bottom-width: 1px; border-right-width: 1px; text-align: center; font-weight: normal;">Pilih mata melajaran</td>
                                            </tr>
                                            @endforelse
                                        </table>
                                    </td>
                                </tr>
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
