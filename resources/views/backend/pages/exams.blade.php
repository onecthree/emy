@extends('backend.layouts.app')
@section('title', 'Kuis')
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
        <h2 class="page-title mb-4">Kuis</h2>
        <div class="top-content">
            <div class="info-exams">
                <h5 class="mb-3">Info kuis</h5>
                <div class="position-relative mb-2">
                    <label class="form-label">Total pembuat kuis</label>
                    <div class="input-group mb-3">
                      <input type="text" class="form-control disabled" value="{{ $totalQuizMakers }}" disabled>
                      <span class="input-group-text">guru</span>
                    </div>
                </div>
                <div class="position-relative">
                    <label class="form-label">Total kuis</label>
                    <div class="input-group mb-3">
                      <input type="text" class="form-control disabled" value="{{ $totalExams }}" disabled>
                      <span class="input-group-text">kuis</span>
                    </div>
                </div>
            </div>
            <form class="form-exams" id="formCreateExams">
                <h5 class="mb-3">Buat kuis baru</h5>
                @csrf
                <div class="position-relative mb-2 d-flex flex-column">
                    <label class="form-label">Alternatif judul (opsional)</label>
                    <input class="form-control" name="title" placeholder="Contoh: Ulangan Matematika Kelas VII-IPA">
                    <span>Bila judul kuis kosong, maka judul bank soal akan digunakan.</span> 
                    <small class="text-danger" id="title_notifier"></small>
                </div>
                <div class="position-relative mb-2">
                    <label class="form-label">Pilih soal</label>
                    <select class="form-select quizzes" name="quiz_id">
                        <option value="">Ketik untuk mencari soal</option>
                    </select>
                    <small class="text-danger" id="quiz_id_notifier"></small>
                </div>
                <div class="position-relative mb-4">
                    <label class="form-label">Kelas</label>
                    <select class="form-select classes" name="kelas_id">
                        <option value="">Ketik untuk mencari kelas</option>
                    </select>
                    <small class="text-danger" id="kelas_id_notifier"></small>
                </div>
                <div class="position-relative mb-2">
                    <label class="form-label">Durasi waktu kuis (menit)</label>
                    <div class="input-group mb-3">
                        <input class="form-control" placeholder="Contoh: 120" name="duration">
                        <span class="input-group-text">menit</span>
                    </div>
                    <small class="text-danger" id="duration_notifier"></small>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Buat soal</button>
                </div>
            </form>
        </div>
        <div class="table-exams">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Judul kuis</th>
                        {{-- <th scope="col">Dari soal</th> --}}
                        <th scope="col">Kelas</th>
                        <th scope="col">Pembuat</th>
                        <th scope="col">Partisipan</th>
                        <th scope="col">Tipe kuis</th>
                        {{-- <th scope="col">Status</th> --}}
                        <th scope="col">&nbsp;</th>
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
                    url: '/exams?page={{ $page }}',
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
                                const copyUnique = (function() {
                                    if( row.unique ) {
                                        return `<li>
                                            <a class="dropdown-item text-primary fw-bold" href="javascript:void(0);" 
                                            onclick="javascript:exams.copy('{{ env('APP_URL') }}/exams/${row.unique}');">
                                                <i class="bi bi-copy"></i>&nbsp; Salin <i>link</i>
                                            </a>
                                        </li>`;
                                    }
                                    return "";
                                })();
                                const detail = (function() {
                                    if( row.unique ) {
                                        return `
                                            <li><a class="dropdown-item text-info fw-bold" href="/exams/detail/${ row.unique }"><i class="bi bi-file-earmark-bar-graph"></i>&nbsp; Detail</a></li>
                                        `;
                                    }
                                    return "";
                                })();
                                const statusTarget = (function() {
                                    console.log("HEHEHE",  row.status);
                                    switch( row.status ) {
                                        case "Belum dimulai":
                                            return `<li>
                                                <a class="dropdown-item text-primary fw-bold" href="#" 
                                                onclick="javascript:exams.startExam(${row.id}, '${row.title}');">
                                                    <i class="bi bi-alarm"></i>&nbsp; Mulai kuis
                                                </a>
                                            </li>`;
                                        break;
                                        case "Sedang berlangsung":
                                            return `<li>
                                                <a class="dropdown-item text-danger fw-bold" href="#" 
                                                onclick="javascript:exams.finishExam(${row.id}, '${row.title}');">
                                                    <i class="bi bi-alarm"></i>&nbsp; Hentikan kuis
                                                </a>
                                            </li>`;
                                        break;
                                    }
                                    return "";
                                })();
                                rows += `
                                <tr>
                                    <th scope="row">${ i + ({{ $page - 1 }} * rowSpan) + 1 }</th>
                                    <td>${row.title}</td>
                                    {{--<td><a href="/quizzes/${row.quiz_id}/question/1" target="_blank">${row.quiz_name}</a></td>--}}
                                    <td>${row.class}</td>
                                    <td>${row.maker}</td>
                                    <td>${row.total_filled_questions} dari ${row.total_siswas} siswa</td>
                                    <td>${row.type}</td>
                                    {{--<td>${row.status}</td>--}}
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                ${statusTarget}
                                                ${copyUnique}
                                                ${detail}
                                                <li><a class="dropdown-item text-info fw-bold" href="#"><i class="bi bi-pencil"></i>&nbsp; Ubah</a></li>
                                                <li><a class="dropdown-item text-danger fw-bold" href="javascript:void(0)" onclick="javascript:exams.delete(${row.id}, '${row.title}');"><i class="bi bi-trash"></i>&nbsp; Hapus</a></li>
                                            </ul>
                                        </div>
                                    </td>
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