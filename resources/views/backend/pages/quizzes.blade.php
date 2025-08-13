    @extends('backend.layouts.app')
@section('title', 'Bank soal')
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

        .info-quizzes {
            width: 49%;
        }

        .form-quizzes {
            width: 49%;
        }
    </style>
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus soal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" onclick="javascript:quizzes.delete();">Iya, hapus</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="putModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formEditQuizzes">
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
                            <div class="position-relative mb-2">
                                <label class="form-label">Mata pelajaran</label>
                                <select class="form-select" name="put_subject_id">
                                    <option value="">Pilih mata pelajaran</option>
                                    @foreach( $mataPelajarans as $mataPelajaran )
                                    <option value="{{ $mataPelajaran->id }}">{{ $mataPelajaran->nama }}</option>
                                    @endforeach
                                </select>
                                <small class="text-danger" id="put_subject_id_notifier"></small>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger" onclick="javascript:quizzes.put();">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="main">
        <h2 class="page-title d-flex justify-content-between mb-4">
            <span>Bank soal</span>
            <a href="/exams" class="btn btn-primary">Buat kuis</a>
        </h2>
        <div class="top-content">
            <div class="info-quizzes">
                <h5 class="mb-3">Info soal</h5>
                <div class="position-relative mb-2">
                    <label class="form-label">Total pembuat soal</label>
                    <div class="input-group mb-3">
                      <input type="text" class="form-control disabled" value="{{ $totalQuizMakers }}" disabled>
                      <span class="input-group-text">guru</span>
                    </div>
                </div>
                <div class="position-relative">
                    <label class="form-label">Total soal</label>
                    <div class="input-group mb-3">
                      <input type="text" class="form-control disabled" value="{{ $totalQuizzes }}" disabled>
                      <span class="input-group-text">soal</span>
                    </div>
                </div>
            </div>
            <form class="form-quizzes" id="formCreateQuizzes">
                <h5 class="mb-3">Buat soal baru</h5>
                @csrf
                <div class="position-relative mb-2">
                    <label class="form-label">Judul</label>
                    <input class="form-control" name="title" placeholder="Contoh: Ulangan Matematika IPA XII">
                    <small class="text-danger" id="title_notifier"></small>
                </div>
                <div class="position-relative mb-2">
                    <label class="form-label">Tipe soal</label>
                    <select class="form-select" name="type">
                        <option value="">Pilih tipe</option>
                        <option value="essay">Esai</option>
                        <option value="multiple_choice">Pilihan ganda</option>
                    </select>
                    <small class="text-danger" id="type_notifier"></small>
                </div>
                <div class="position-relative mb-2">
                    <label class="form-label">Mata pelajaran</label>
                    <select class="form-select" name="subject_id">
                        <option value="">Pilih mata pelajaran</option>
                        @foreach( $mataPelajarans as $mataPelajaran )
                        <option value="{{ $mataPelajaran->id }}">{{ $mataPelajaran->nama }}</option>
                        @endforeach
                    </select>
                    <small class="text-danger" id="subject_id_notifier"></small>
                </div>
                {{--
                <div class="position-relative mb-4">
                    <label class="form-label">Total pertanyaan</label>
                    <input class="form-control" name="total_questions" placeholder="Contoh: 12">
                    <small class="text-danger" id="total_questions_notifier"></small>
                </div>
                --}}
                <div class="position-relative mb-4">
                    <label class="form-label">Total pertanyaan</label>
                    <select class="form-select" name="total_questions" autocomplete="off">
                        <option>Pilih jumlah soal</option>
                        <option value="5">5 soal</option>
                        <option value="10">10 soal</option>
                        <option value="20">20 soal</option>
                    </select>
                    <small class="text-danger" id="total_questions_notifier"></small>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Buat soal</button>
                </div>
            </form>
        </div>
        <div class="table-quizzes">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Judul</th>
                        <th scope="col">Tipe soal</th>
                        <th scope="col">Pertanyaan terisi</th>
                        <th scope="col">Mata pelajaran</th>
                        <th scope="col">&nbsp;</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" class="text-center p-3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="6" class="text-center p-3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="6" class="text-center p-3">Memuat...</td>
                    </tr>
                    <tr>
                        <td colspan="6" class="text-center p-3">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="6" class="text-center p-3">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
            <div class="table-pagination">
                <div>
                    Menampilkan {{ (($page > 1 ? $page : 1) * $limit) - 4 }} - {{ (($page > 1 ? $page : 1) * $limit) > $totalQuizzes ? $totalQuizzes : (($page > 1 ? $page : 1) * $limit) }} dari {{ $totalQuizzes }} data
                </div>
                <div class="d-flex flex-direction-row gap-2">
                    <a href="/quizzes?page={{ $page > 1 ? $page - 1 : 1 }}" class="btn btn-primary disabled back" disabled>Kembali</a>
                    <div class="page-buttons">
                    </div>
                    <a href="/quizzes?page={{ $page + 1 }}" class="btn btn-primary disabled next" disabled>Berikut</a>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        const quizzes = {
            _quizId: null,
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
                    url: '/quizzes?page={{ $page }}',
                    type: 'get',
                    headers: {
                        "content-type": "application/json",
                    },
                    success: function( response ) {
                        const data = response.data.quizzes;
                        const total = response.data.total_quizzes;
                        let rows = "";
                        if( data.length ) {
                            let rowSpan = 5;
                            for( let i = 0; i < data.length; i++ ) {
                                const row = data[i];
                                rows += `
                                <tr>
                                    <th scope="row">${ i + ({{ $page - 1 }} * rowSpan) + 1 }</th>
                                    <td>${row.title}</td>
                                    <td>${row.type}</td>
                                    <td>${row.total_filled_questions} dari ${row.total_questions} soal</td>
                                    <td>${row.mata_pelajaran}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="/quizzes/${row.id}/question/1" class="dropdown-item text-primary fw-bold"><i class="bi bi-printer"></i>&nbsp; Atur</a></li>
                                                <li> <a href="javascript:void(0);" class="dropdown-item text-info fw-bold" onclick="javascript:quizzes.putModal(${ row.id }, '${ row.title }');"><i class="bi bi-pencil-square"></i>&nbsp; Ubah</a></li>
                                                <li><a class="dropdown-item text-danger fw-bold" onclick="javascript:quizzes.delete(${row.id}, '${row.title}');"><i class="bi bi-trash"></i>&nbsp; Hapus</a></li>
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
                                    <td colspan="6" class="text-center p-3">&nbsp;</td>
                                </tr>
                                `;
                            }
                        } else {
                            for( let i = 0; i < 5; i++ ) {
                                const row = data[i];
                                rows += `
                                <tr>
                                    <td colspan="6" class="text-center p-3">${ i === 2 ? "Tidak ada data" : "&nbsp;"}</td>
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
                            quizzes.error("#formCreateQuizzes", val, json.errors[val]);
                        });
                    },
                });
            },
            post: function( e ) {
                e.preventDefault();

                quizzes.clear("#formCreateQuizzes");

                $.ajax({
                    url: '/quizzes',
                    type: 'post',
                    data: $(this).serialize(),
                    success: function( response ) {
                        window.location.reload();
                    },
                    error: function( response, status, xhr ) {
                        const json = response.responseJSON;
                        Object.keys(json.errors).forEach(( val ) => {
                            quizzes.error("#formCreateQuizzes", val, json.errors[val]);
                        });
                    },
                });
            },
            put: function( e ) {
                e.preventDefault();
                title = $("input[name=put_title]").val();
                subject = $("select[name=put_subject_id]").find(":selected").val();
                $.ajax({
                    type: "put",
                    data: `_token={{ csrf_token() }}&quiz_id=${quizzes._quizId}&put_title=${title}&put_subject_id=${subject}`,
                    success: function( response ) {
                        window.location.reload();
                    },
                    error: function( response, status, xhr ) {
                        const json = response.responseJSON;
                        Object.keys(json.errors).forEach(( val ) => {
                            quizzes.error("#putModal", val, json.errors[val]);
                        });
                    }
                });
            },
            putModal: function( id = null, title = null ) {
                quizzes._quizId = id;
                $("#putModal .modal-title").html(`Ubah data soal "${ title }"`);
                $("#putModal input[name=put_title]").val(title);
                $("#putModal").modal("show");   
            },
            delete: function( id = null, title = null ) {
                if( (!id || id === null) && quizzes._quizId ) {
                    $.ajax({
                        type: "delete",
                        data: `_token={{ csrf_token() }}&quiz_id=${quizzes._quizId}`,
                        success: function( response ) {
                            window.location.reload();
                        },
                        error: function( response, status, xhr ) {
                            const json = response.responseJSON;
                            alert(json.errors.quiz_id);
                        }
                    });
                } else {
                    quizzes._quizId = id;
                    $("#deleteModal .modal-body").html(`Hapus "${ title }"?`);
                    $("#deleteModal").modal("show");
                }
            }
        };

        $(document).ready(function() {
            $("#formCreateQuizzes").submit(quizzes.post);
            $("#formEditQuizzes").submit(quizzes.put);
            quizzes.get();
        });
    </script>
@endsection