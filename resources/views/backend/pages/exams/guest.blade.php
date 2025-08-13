@extends('backend.layouts.app')
@section('title', "Mulai ujian - {$exam->getTitle()}")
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
        <h2>Ujian "{{ $exam->getTitle() }}"</h2>
        <div class="info-exam">
            <span>Total soal: {{ $exam->quiz->total_questions }}</span>
            <span>Durasi ujian: {{ $exam->duration }} menit</span>
            <button type="button" class="btn btn-primary mt-3" onclick="javascript:guest.post({{ $exam->id }}, '_');">Mulai ujian</button>
        </div>
    </div>
    <script type="text/javascript">
        const guest = {
            post: function( id = null, title = null ) {
                if( title ) {
                    $("#alertModal .modal-title").html(`Mulai ujian sekarang?`);
                    $("#alertModal .modal-body").html(`Saat ujian sudah dimulai, maka waktu durasi akan terus berjalan.`);
                    $("#alertModal .submit").attr("onclick", `javascript:guest.post(${id});`);
                    $("#alertModal .submit").html("Iya, mulai");
                    $("#alertModal").modal("show");
                } else {
                    $.ajax({
                        url: "/{{ $request->path() }}",
                        type: "post",
                        data: `_token={{ csrf_token() }}`,
                        success: function() {
                            window.location.href = "/{{ $request->path() }}/question/1";
                        },
                        error: function() {
                            // TODO
                        },
                    });
                }
            },
        };
    </script>
@endsection