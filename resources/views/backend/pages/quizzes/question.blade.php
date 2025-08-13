@extends('backend.layouts.app')
@section('title', "Soal \"{$question->quiz->title}\" - Soal {$question->no}")
@section('content')
    <style type="text/css">
        #main {
            width: 75%;
        }

        .table-pagination {
            display: flex;
            justify-content: flex-end;
            gap: .3rem;
        }

        .top-content {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
        }

        .info-question {
            width: 49%;
        }

        .form-question {
            width: 49%;
        }

        .question {
            height: 150px;
        }

        .essay-answer {
            height: 100px;
        }

        .question-row-col-view {

        }

        .square-no {
            height: 45px;
            width: 45px;
            display: flex;
            justify-content: center;
            align-items: center;
            vertical-align: middle;
            font-weight: bold;
        }

        .info-rows {
            display: flex;
            flex-direction: row;
            gap: .5rem;
        }

        .info-cols {
            display: grid;
            grid-template-columns: repeat(9, 1fr);
            gap: 1rem;
        } 
        @media only screen and (max-width: 1200px) {
            #main {
                width: 100%;
            }

            .top-content {
                display: flex;
                justify-content: space-between;
                gap: 1rem;
            }

            .info-question {
                width: 50%;
            }

            .form-question {
                width: 50%;
            }

            .question {
                height: 150px;
                width: 100%;
            }

            .essay-answer {
                height: 100px;
                width: 100%;
            }

            .square-no {
                height: 45px;
                width: 45px;
                display: flex;
                justify-content: center;
                align-items: center;
                vertical-align: middle;
                font-weight: bold;
            }

            .info-cols {
                display: grid;
                grid-template-columns: repeat(8, 1fr);
            }
        }

        @media only screen and (max-width: 800px) {
            #main {
                width: 100%;
            }

            .top-content {
                display: flex;
                flex-direction: column-reverse;
                justify-content: space-between;
                gap: 1rem;
            }

            .info-question {
                width: 100%;
            }

            .form-question {
                width: 100%;
            }

            .question {
                height: 150px;
                width: 100%;
            }

            .essay-answer {
                height: 100px;
                width: 100%;
            }

            .square-no {
                height: 45px;
                width: 45px;
                display: flex;
                justify-content: center;
                align-items: center;
                vertical-align: middle;
                font-weight: bold;
            }

            .info-cols {
                display: grid;
                grid-template-columns: repeat(10, 1fr);
            }
        }

        @media only screen and (max-width: 600px) {
            #main {
                width: 100%;
            }

            .top-content {
                display: flex;
                flex-direction: column-reverse;
                justify-content: space-between;
                gap: 1rem;
            }

            .info-question {
                width: 100%;
            }

            .form-question {
                width: 100%;
            }

            .question {
                height: 150px;
                width: 100%;
            }

            .essay-answer {
                height: 100px;
                width: 100%;
            }

            .square-no {
                height: 45px;
                width: 45px;
                display: flex;
                justify-content: center;
                align-items: center;
                vertical-align: middle;
                font-weight: bold;
            }

            .info-cols {
                display: grid;
                grid-template-columns: repeat(5, 1fr);
            }
        }
    </style>
    <div class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus soal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" onclick="javascript:questionObject.delete();">Iya, hapus</button>
                </div>
            </div>
        </div>
    </div>
    <div id="main">
        <a href="/quizzes" class="btn btn-primary mb-2" style="width: fit-content;">Kembali</a>
        <h2 class="page-title mb-2 d-flex justify-content-between">
            <span>
                <span>Soal nomor {{ $question->no }}</span>
                <a href="javascript:void(0);" class="text-danger" style="font-size: 1.7rem;" onclick="javascript:questionObject.delete({{ $question->id }}, {{ $questionNumber }});""><i class="bi bi-trash-fill"></i></a>
            </span>
            <span>{{ $question->type->getLabel() }}</span>
        </h2>
        <h4 class="page-title mb-4">Soal "{{ $question->quiz->title }}"</h4>
        <div class="top-content">
            <form class="form-question" id="formCreateQuestion">
                <h4>Formulir soal</h4>
                @csrf
                <div class="position-relative mb-2">
                    <label class="form-label">Pertanyaan</label>
                    <textarea class="form-control question" name="question">{{ $question->question }}</textarea>
                    <small class="text-danger" id="question_notifier"></small>
                </div>
                @if( $question->type === \App\Enums\QuizType::Essay )
                <div class="position-relative mb-4">
                    <label class="form-label">Jawaban</label>
                    <textarea class="form-control essay-answer" name="essay_answer">{{ $question->essay_answer }}</textarea>
                    <small class="text-danger" id="essay_answer_notifier"></small>
                </div>
                @elseif( $question->type === \App\Enums\QuizType::MultipleChoice )
                <div class="position-relative mb-4">
                    <label class="form-label">Jawaban</label>
                    <div id="multipleChoices" class="d-flex flex-column gap-2">
                        @forelse( $question->multiple_choice_answer as $key => $answer )
                        <div class="d-flex gap-2" id="multiple_choice_{{ $key + 1 }}" data-order="{{ $key + 1 }}">
                            <input class="form-check-input" type="radio" autocomplete="off" name="multiple_choice_answered" value="{{ $key + 1}}"{{ (int)$question->multiple_choice_answered === ($key + 1) ? ' checked' : ''}}>
                            <label class="form-label">{{ chr($key + 65); }}.</label>
                            <div>
                                <div class="d-flex flex-row gap-2">
                                    <input type="text" class="form-control" name="multiple_choice_{{ $key + 1 }}" style="width: 100%;" placeholder="Contoh: Pangeran Diponegoro" value="{{ $answer }}">
                                    <button type="button" class="btn btn-danger" onclick="javascript:questionObject.del('multiple_choice_{{ $key + 1 }}');"><i class="bi bi-trash"></i></button>
                                </div>
                                <small class="text-danger" id="multiple_choice_{{ $key + 1 }}_notifier"></small>
                            </div>
                        </div>
                        @empty
                        <div class="d-flex gap-2" id="multiple_choice_1" data-order="1">
                            <input class="form-check-input" type="radio" autocomplete="off" name="multiple_choice_answered" value="1">
                            <label class="form-label">A.</label>
                            <div>
                                <div class="d-flex flex-row gap-2">
                                    <input type="text" class="form-control" name="multiple_choice_1" style="width: 100%;" placeholder="Contoh: Pangeran Diponegoro">
                                    <button type="button" class="btn btn-danger" onclick="javascript:questionObject.del('multiple_choice_1');"><i class="bi bi-trash-fill"></i></button>
                                </div>
                                <small class="text-danger" id="multiple_choice_1_notifier"></small>
                            </div>
                        </div>
                        <div class="d-flex gap-2" id="multiple_choice_2" data-order="2">
                            <input class="form-check-input" type="radio" autocomplete="off" name="multiple_choice_answered" value="2">
                            <label class="form-label">B.</label>
                            <div>
                                <div class="d-flex flex-row gap-2">
                                    <input type="text" class="form-control" name="multiple_choice_2" style="width: 100%;" placeholder="Contoh: Pangeran Diponegoro">
                                    <button type="button" class="btn btn-danger" onclick="javascript:questionObject.del('multiple_choice_2');"><i class="bi bi-trash-fill"></i></button>
                                </div>
                                <small class="text-danger" id="multiple_choice_2_notifier"></small>
                            </div>
                        </div>
                        @endforelse
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn btn-primary" onclick="javascript:questionObject.add();">+ Opsi jawaban</button>
                    </div>
                    <small class="text-dark" id="total_questions_notifier"></small>
                </div>
                @endif
                @if( $question->type === \App\Enums\QuizType::MultipleChoice )
                <div class="d-flex justify-content-between">
                    <div class="d-flex justify-content-between gap-2">                        
                        <input type="radio" class="form-check-input" autocomplete="off" checked>
                        <span>Klik lingkaran cek untuk <br>menandai jawaban benar.</span>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                </div>
                @else
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                </div>
                @endif
            </form>
            <div class="info-question">
                <h4>Kotak soal</h4>
                <div class="info-cols">
                    @for( $i = 1; $i <= $question->quiz->total_questions; $i += 1 )
                        <a href="/quizzes/{{ $question->quiz->id }}/question/{{ $i }}" class="border text-light square-no rounded{{ in_array($i, $idFilledQuestions) ? ' bg-primary' : ' bg-secondary' }}">{{ $i }}</a>
                    @endfor
                    <button type="button" class="border rounded text-light bg-primary square-no" style="font-size: 2rem;" onclick="javascript:questionObject.post();">+</button>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        const questionObject = {
            _deleteId: null,
            _multiple_choice_view: {{ count($question->multiple_choice_answer) > 0  ? count($question->multiple_choice_answer) + 1 : 2 }},
            _multiple_choice_last: {{ count($question->multiple_choice_answer) > 0  ? count($question->multiple_choice_answer) + 1 : 2 }},
            clear: function( el ) {
                $(el).find("small").empty();
                $(el).find("small").removeClass("text-danger");
            },
            error: function( el, label, message) {
                $(el).find(`#${label}_notifier`).addClass("text-danger");
                $(el).find(`#${label}_notifier`).html(message);
            },
            delete: function( id = null, no = null ) {
                if( (!id || id === null) && questionObject._deleteId ) {
                    $.ajax({
                        type: "delete",
                        data: `_token={{ csrf_token() }}&quiz_id=${questionObject._deleteId}`,
                        success: function( response ) {
                            const latest_no = response.data.latest_no;
                            if( latest_no && {{ $questionNumber }} < latest_no ) {
                                window.location.reload();
                            } else {
                                window.location.href = `/quizzes/{{ $question->quiz->id }}/question/${latest_no - 1}`;    
                            }
                        },
                        error: function( response, status, xhr ) {
                            const json = response.responseJSON;
                            alert(json.errors.quiz_id);
                        }
                    });
                } else {
                    questionObject._deleteId = id;
                    $(".modal .modal-body").html(`Hapus soal nomor ${ no }?`);
                    $(".modal").modal("show");   
                }
            },
            del: function( target ) {
                if( questionObject._multiple_choice_view > 3 ) {
                    $(`#${target}`).remove();
                    // Set to base A letter index
                    questionObject._multiple_choice_view = 1;
                    const choices = $("#multipleChoices").find("div[data-order]");
                    for( let i = 0; i < choices.length; i += 1 ) {
                        $(choices[i]).find("label").html(
                            String.fromCharCode(questionObject._multiple_choice_view + 64) + "."
                        );
                        questionObject._multiple_choice_view += 1;
                    }
                }
            },
            add: function() {
                $("#multipleChoices").append(`
                <div class="d-flex gap-2" id="multiple_choice_${questionObject._multiple_choice_last}"  data-order="${questionObject._multiple_choice_view}">
                    <input class="form-check-input" type="radio" autocomplete="off" name="multiple_choice_answered" value="${questionObject._multiple_choice_last}">
                    <label class="form-label">${String.fromCharCode(questionObject._multiple_choice_view + 64)}.</label>
                    <div>
                        <div class="d-flex flex-row gap-2">
                            <input type="text" class="form-control" name="multiple_choice_${questionObject._multiple_choice_last}"  placeholder="Contoh: Pangeran Diponegoro">
                            <button type="button" class="btn btn-danger" onclick="javascript:questionObject.del('multiple_choice_${questionObject._multiple_choice_last}');"><i class="bi bi-trash"></i></button>
                        </div>
                        <small class="text-danger" id="multiple_choice_${questionObject._multiple_choice_last}_notifier"></small>
                    </div>
                </div>
                `);
                questionObject._multiple_choice_view += 1;
                questionObject._multiple_choice_last += 1;
            },
            post: function() {
                $.ajax({
                    url: '/{{ $request->path() }}',
                    type: 'post',
                    data: "_token={{ csrf_token() }}",
                    success: function( response ) {
                        window.location.reload();
                    },
                    error: function( response, status, xhr ) {
                        const json = response.responseJSON;
                        Object.keys(json.errors).forEach(( val ) => {
                            console.log(val);
                            questionObject.error("#formCreateQuestion", val, json.errors[val]);
                        });
                    },
                });
            },
            put: function( e ) {
                e.preventDefault();

                questionObject.clear("#formCreateQuestion");

                $.ajax({
                    url: '/{{ $request->path() }}',
                    type: 'put',
                    data: $(this).serialize(),
                    success: function( response ) {
                        window.location.reload();
                    },
                    error: function( response, status, xhr ) {
                        const json = response.responseJSON;
                        Object.keys(json.errors).forEach(( val ) => {
                            console.log(val);
                            questionObject.error("#formCreateQuestion", val, json.errors[val]);
                        });
                    },
                });
            }
        };

        $(document).ready(function() {
            $("#formCreateQuestion").submit(questionObject.put);
            // $("#addChoices").click(questionObject.add);
        });
    </script>
@endsection