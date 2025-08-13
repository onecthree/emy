@extends('backend.layouts.app')
@section('title', "Daftar Nilai - {$siswa->user->name}")
@section('content')
    <style type="text/css">
        #main {
            width: 65%;
        }

        .table-pagination {
            display: flex;
            justify-content: space-between;
            gap: .3rem;
        }

        .top-content {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
        }

        .info-exams {
            width: 49%;
        }

        .form-exams {
            width: 49%;
        }

        .select2-selection__rendered {
            vertical-align: middle;
            line-height: 34px !important;
        }

        .select2-container .select2-selection--single {
            height: 35px !important;
        }

        .select2-selection__arrow {
            height: 34px !important;
        }

        .top-content {
            display: flex;
            flex-direction: row;
            width: 100%;
            margin-top: .5rem;
            margin-bottom: 2.5rem;
        }

        .left-top-content {
            display: flex;
            width: 50%;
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
    <div class="modal fade" id="putModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formEditExams">
                    <div class="modal-header">
                        <h5 class="modal-title">Ubah data soal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="position-relative">
                            <label class="form-label">Judul soal</label>
                            <input class="form-control" name="put_title" placeholder="Contoh: Ulangan Matematika IPA XII">
                            <small class="text-danger" id="put_title_notifier"></small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger" onclick="javascript:exams.put();">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="main">
        <h2 class="page-title mb-4 d-flex justify-content-between">
            <span>Daftar Nilai</span>
            <span>{{ $siswa->user->name }}</span>
        </h2>
        <div class="table-exams">
        <div class="top-content">
            <div class="left-top-content">
                <div class="position-relative">
                    <label class="form-label">Mata pelajaran</label>
                    <select class="form-select" name="subject" autocomplete="off">
                        <option value="0" {{ $subject === 0 ? ' :selected' : '' }}>Semua mata pelajaran</option>
                        @foreach( $mataPelajarans as $mataPelajaran )
                        <option value="{{ $mataPelajaran->id }}"{{ $subject === $mataPelajaran->id ? ' selected' : ''}}>{{ $mataPelajaran->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="right-top-content">
                
            </div>
        </div>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Judul kuis</th>
                        <th scope="col">Mata pelajaran</th>
                        <th scope="col">Tipe soal</th>
                        <th scope="col">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="7" class="text-center p-3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="7" class="text-center p-3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="7" class="text-center p-3">Memuat...</td>
                    </tr>
                    <tr>
                        <td colspan="7" class="text-center p-3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="7" class="text-center p-3">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            <div class="table-pagination">
                <div>
                    Menampilkan {{ (($page > 1 ? $page : 1) * $limit) - 4 }} - {{ (($page > 1 ? $page : 1) * $limit) > $totalExams ? $totalExams : (($page > 1 ? $page : 1) * $limit) }} dari {{ $totalExams }} data
                </div>
                <div class="d-flex flex-direction-row gap-2">
                    <a href="/exams?page={{ $page > 1 ? $page - 1 : 1 }}" class="btn btn-primary disabled back" disabled>Kembali</a>
                    <div class="page-buttons">
                    </div>
                    <a href="/exams?page={{ $page + 1 }}" class="btn btn-primary disabled next" disabled>Berikut</a>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        const exams = {
            _examId: null,
            clear: function( el ) {
                $(el).find("small").empty();
                $(el).find("small").removeClass("text-danger");
            },
            error: function( el, label, message) {
                $(el).find(`#${label}_notifier`).addClass("text-danger");
                $(el).find(`#${label}_notifier`).html(message);
            },
            get: function() {
                $.ajax({
                    url: '/{{ request()->path() }}?page={{ $page }}',
                    type: 'get',
                    headers: {
                        "content-type": "application/json",
                    },
                    success: function( response ) {
                        const data = response.data.exams;
                        const total = response.data.total_exams;
                        let rows = "";
                        if( data.length ) {
                            let rowSpan = 5;
                            for( let i = 0; i < data.length; i++ ) {
                                const row = data[i];
                                rows += `
                                <tr>
                                    <th scope="row">${ i + ({{ $page - 1 }} * rowSpan) + 1 }</th>
                                    <td>${row.title}</td>
                                    {{--<td><a href="#" target="_blank">${row.title}</a></td>--}}
                                    <td>${row.mata_pelajaran}</td>
                                    <td>${row.tipe}</td>
                                    <td>${row.score}</td>
                                </tr>
                                `;
                                rowSpan -= 1;
                            }
                            for( let i = 0; i < rowSpan; i += 1 ) {
                                rows += `
                                <tr>
                                    <td colspan="7" class="text-center p-3">&nbsp;</td>
                                </tr>
                                `;
                            }
                        } else {
                            for( let i = 0; i < 5; i++ ) {
                                const row = data[i];
                                rows += `
                                <tr>
                                    <td colspan="7" class="text-center p-3">${ i === 2 ? "Tidak ada data" : "&nbsp;"}</td>
                                </tr>
                                `;
                            }
                        }
                        // console.log(rows);
                        $("table tbody").html(rows);
                        $(".page-buttons").html(`
                            <button class="btn btn-primary">{{ $page }}</button>
                        `);

                        const limit = {{ $limit }};
                        const currlen = data.length;
                        const currtotal = {{ ($page * $limit) - $limit }} + currlen;
                        if( {{ $page }} !== 1 ) {
                            $(".back").removeClass("disabled");
                            $(".back").attr("disabled", false);
                        }

                        if( total > currtotal ) {
                            $(".next").removeClass("disabled");
                            $(".next").attr("disabled", false);
                        }
                    },
                    error: function( response, status, xhr ) {
                        const json = response.responseJSON;
                        Object.keys(json.errors).forEach(( val ) => {
                            exams.error("#formCreateExams", val, json.errors[val]);
                        });
                    },
                });
            },
            post: function( e ) {
                e.preventDefault();

                exams.clear("#formCreateExams");

                $.ajax({
                    url: '/exams',
                    type: 'post',
                    data: $(this).serialize(),
                    success: function( response ) {
                        window.location.reload();
                    },
                    error: function( response, status, xhr ) {
                        const json = response.responseJSON;
                        Object.keys(json.errors).forEach(( val ) => {
                            exams.error("#formCreateExams", val, json.errors[val]);
                        });
                    },
                });
            },
            put: function( e ) {
                e.preventDefault();
                title = $("input[name=put_title]").val();
                $.ajax({
                    type: "put",
                    data: `_token={{ csrf_token() }}&exam_id=${exams._examId}&put_title=${title}`,
                    success: function( response ) {
                        window.location.reload();
                    },
                    error: function( response, status, xhr ) {
                        const json = response.responseJSON;
                        Object.keys(json.errors).forEach(( val ) => {
                            exams.error("#putModal", val, json.errors[val]);
                        });
                    }
                });
            },
            putModal: function( id = null, title = null ) {
                exams._examId = id;
                $("#putModal .modal-title").html(`Ubah data soal "${ title }"`);
                $("#putModal input[name=put_title]").val(title);
                $("#putModal").modal("show");   
            },
            delete: function( id = null, title = null ) {
                if( title ) {
                    $("#alertModal .modal-title").html(`Hapus kuis`);
                    $("#alertModal .modal-body").html(`Hapus kuis "${title}"?`);
                    $("#alertModal .submit").attr("onclick", `javascript:exams.delete(${id});`);
                    $("#alertModal .submit").html("Iya, hapus");
                    $("#alertModal").modal("show");
                } else {
                    $.ajax({
                        type: "delete",
                        data: `_token={{ csrf_token() }}&exam_id=${id}`,
                        success: function( response ) {
                            window.location.reload();
                        },
                        error: function( response, status, xhr ) {
                            const json = response.responseJSON;
                            alert(json.errors.quiz_id);
                        }
                    });
                }
            },
            startExam: function( id = null, title = null ) {
                if( title ) {
                    $("#alertModal .modal-title").html(`Mulai kuis`);
                    $("#alertModal .modal-body").html(`Mulai kuis "${title}" sekarang?`);
                    $("#alertModal .submit").attr("onclick", `javascript:exams.startExam(${id});`);
                    $("#alertModal .submit").html("Iya, mulai");
                    $("#alertModal").modal("show");
                } else {
                    $.ajax({
                        url: "/exams",
                        type: "put",
                        data: `_token={{ csrf_token() }}&exam_id=${id}&started_at=1`,
                        success: function() {
                            window.location.reload();
                        },
                        error: function() {
                            // TODO
                        },
                    });
                }
            },
            finishExam: function( id = null, title = null ) {
                if( title ) {
                    $("#alertModal .modal-title").html(`Hentikan kuis`);
                    $("#alertModal .modal-body").html(`Hentikan kuis "${title}" sekarang?`);
                    $("#alertModal .submit").attr("onclick", `javascript:exams.finishExam(${id});`);
                    $("#alertModal .submit").html("Iya, hentikan");
                    $("#alertModal").modal("show");
                } else {
                    $.ajax({
                        url: "/exams",
                        type: "put",
                        data: `_token={{ csrf_token() }}&exam_id=${id}&finished_at=1`,
                        success: function() {
                            window.location.reload();
                        },
                        error: function() {
                            // TODO
                        },
                    });
                }
            },
            copy: function( text ) {
                var input = document.createElement('input');
                input.setAttribute('value', text);
                document.body.appendChild(input);
                input.select();
                var result = document.execCommand('copy');
                document.body.removeChild(input);
                return result;
            },
        };

        $('select[name=subject]').change(function() {
            const value = $('select[name=subject]').find(":selected").val();
            window.location.href = `/{{ request()->path() }}?page={{ $page }}&subject=${value}`;
        });

        $(document).ready(function() {
            $("#formCreateExams").submit(exams.post);
            $("#formEditExams").submit(exams.put);
            exams.get();
            $('.quizzes').select2({
                ajax: {
                    delay: 650,
                    url: "/exams/quizzes",
                    type: "get",
                    data: function (params) {
                        return {
                            search: params.term,
                            page: params.page || 1
                        };
                    },
                    headers: {
                        "content-type": "application/json",
                    },
                    dataType: 'json',
                }
            });
            $('.classes').select2({
                ajax: {
                    delay: 650,
                    url: "/exams/classes",
                    type: "get",
                    data: function (params) {
                        return {
                            search: params.term,
                            page: params.page || 1
                        };
                    },
                    headers: {
                        "content-type": "application/json",
                    },
                    dataType: 'json',
                }
            });
        });
    </script>
@endsection