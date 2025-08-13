@extends('backend.layouts.app')
@section('title', "Ujian selesai - {$exam->getTitle()}")
@section('content')
    <style type="text/css">
        .info-exam {
            font-size: 2rem;   
            display: flex;
            flex-direction: column;
            width: fit-content;
        }
    </style>
    <div class="modal fade" id="alertModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger submit"></button>
                </div>
            </div>
        </div>
    </div>
    <div id="main">
        @if( !$exam->finished_at && $examGuest->finished_at )
            <h2>Anda telah menyelesaikan tugas "{{ $exam->getTitle() }}"</h2>
        @elseif( $exam->finished_at ) 
            <h2>Durasi tugas "{{ $exam->getTitle() }}" telah habis</h2>
        @endif
        <div class="info-exam">
            <span>Total soal: {{ $exam->quiz->total_questions }}</span>
            <span>Jawaban terisi: {{ $totalAnswerFilled }}</span>
            <span>Durasi tugas: {{ $exam->duration }} menit</span>
            <span>Durasi pengerjaan: {{ $examGuest->totalDuration() }} menit</span>
        </div>
    </div>
@endsection