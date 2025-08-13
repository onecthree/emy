@php
use Illuminate\Support\Arr;
    
if(! function_exists('randOrder') ) {
    function randOrder( int $max )
    {
        $arr = [];
        for( $i = 0; $i < $max; $i += 1 ) {
            rand_tt:
            $rand = rand(0, $max-1);
            if( in_array($rand, $arr) ) {
                goto rand_tt;
            }
            $arr []= $rand;
        }

        return $arr;
    }
}
@endphp

@extends('backend.layouts.app')
@section('title', "Ujian \"{$question->quiz->title}\" - Soal {$questionNumber}")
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

        .question-p {
            height: 150px;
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
    @if( $examQuest )
    <div class="modal fade" tabindex="-1" id="deleteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus jawaban</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" onclick="javascript:questionObject.delete({{ $examQuest->id }});">Iya, hapus</button>
                </div>
            </div>
        </div>
    </div>
    @endif
    <div id="main">
        <h2 class="page-title mb-2 d-flex justify-content-between">
            <span>Soal nomor {{ $questionNumber }}</span>
            <span>{{ $question->type->getLabel() }}</span>
        </h2>
        <h4 class="page-title mb-4">Kuis "{{ $question->quiz->title }}"</h4>
        <div class="d-flex justify-content-between">
            <a href="javascript:void(0);" onclick="javascript:questionObject.post({{ $examGuest->id }}, '_');" class="btn btn-secondary mb-3" style="width: fit-content;">Kumpulkan ujian</a>
            <h3><span class="timer">--:--:--</span> / <span class="timer-end">--:--:--</span></h3>
        </div>
        <div class="top-content">
            <form class="form-question" id="formCreateQuestion" autocomplete="off">
                <h4>Formulir soal</h4>
                @csrf
                <div class="position-relative mb-2">
                    <label class="form-label">Pertanyaan</label>
                    <p class="form-control question-p">{{ $question->question }}</p>
                    <small class="text-danger" id="question_notifier"></small>
                </div>
                @if( $question->type === \App\Enums\QuizType::Essay )
                <div class="position-relative mb-4">
                    <label class="form-label">Jawaban</label>
                    <textarea class="form-control essay-answer" name="essay_answer" autocomplete="off" placeholder="Isi jawaban Anda">{{ $examQuest->essay_answer ?? '' }}</textarea>
                    <small class="text-danger" id="essay_answer_notifier"></small>
                </div>
                @elseif( $question->type === \App\Enums\QuizType::MultipleChoice )
                <div class="position-relative mb-4">
                    <label class="form-label">Jawaban</label>
                    <div id="multipleChoices" class="d-flex flex-column gap-2">
                        @php $rands = randOrder(count($question->multiple_choice_answer)) @endphp
                        @php $k = 0; @endphp
                        @for( $i = 0; $i < count($rands); $i += 1 )
                            @php $key = $rands[$i]; @endphp
                            <div class="form-check">
                                <input class="form-check-input" type="radio" autocomplete="off" name="choice_answer" value="{{ $key }}" id="multiple_choice_{{ $key }}" 
                                @if( $examQuest && $examQuest->multiple_choice_answer !== null && ((int)$examQuest->multiple_choice_answer) === $key )
                                checked
                                @endif
                                >
                                <label class="form-check-label" for="multiple_choice_{{ $key }}">
                                    {{ chr($i + 65); }}. {{ $question->multiple_choice_answer[$key] }}
                                </label>
                            </div>
                        @endfor
                    </div>
                    <small class="text-dark" id="total_questions_notifier"></small>
                </div>
                @endif
                <div class="d-flex justify-content-end gap-2">
                    @if( $examQuest && $examQuest->multiple_choice_answer !== null )
                    <button type="button" class="btn btn-danger" onclick="javascript:questionObject.delete({{ $examQuest->id }}, '{{ $questionNumber }}')">Hapus jawaban</button>
                    @endif
                    <button type="submit" class="btn btn-primary">{{ $examQuest ? 'Ubah' : 'Simpan' }} jawaban</button>
                </div>
            </form>
            <div class="info-question">
                <h4>Kotak soal</h4>
                <div class="info-cols">
                    @for( $i = 0; $i < $question->quiz->total_questions; $i += 1 )
                        <a href="/exams/{{ $exam->unique }}/question/{{ $i + 1 }}" class="border text-light square-no rounded{{ in_array($i, $answeredQuestions) ? ' bg-primary' : ' bg-secondary' }}">{{ $i + 1 }}</a>
                    @endfor
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        const questionObject = {
            _duration: {{ $examGuest->duration($exam)->format('U') }},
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
                if( id && !no ) {
                    $.ajax({
                        type: "delete",
                        data: `_token={{ csrf_token() }}&quest_id=${id}`,
                        success: function( response ) {
                            window.location.reload();
                        },
                        error: function( response, status, xhr ) {
                            const json = response.responseJSON;
                            alert(json.errors.quest_id);
                        }
                    });
                } else {
                    questionObject._deleteId = id;
                    $("#deleteModal .modal-body").html(`Hapus jawaban soal ${ no }?`);
                    $("#deleteModal").modal("show");   
                }
            },
            del: function( target ) {
                if( questionObject._multiple_choice_view > 2 ) {
                    $(`#${target}`).remove();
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
            },
            post: function( id = null, title = null ) {
                if( title ) {
                    $("#alertModal .modal-title").html(`Kumpulkan ujian sekarang?`);
                    $("#alertModal .modal-body").html(`Saat ujian telah dikumpulkan, maka jawaban tidak dapat diubah lagi.`);
                    $("#alertModal .submit").attr("onclick", `javascript:questionObject.post(${id});`);
                    $("#alertModal .submit").html("Iya, kumpulkan");
                    $("#alertModal").modal("show");
                } else {
                    $.ajax({
                        url: "/{{ $request->path() }}",
                        type: "post",
                        data: `_token={{ csrf_token() }}`,
                        success: function() {
                            window.location.href = "/exams/{{ $unique }}/finished";
                        },
                        error: function() {
                            // TODO
                        },
                    });
                }
            },
            durationToReadable: function ( duration ) {
                if( !duration || duration < 0 ) {
                    return {
                        hour: "00",
                        min: "00",
                        sec: "00",
                    };
                }

                let hour = 0; let min = 0; let sec = 0;
                if( (hour = duration / 3600) >= 1.0 ) {
                    hour = parseInt(hour);
                    hour = hour > 9 ? hour : `0${hour}`;
                    duration -= hour * 3600;
                } else {
                    hour = "00";
                }

                if( (min = duration / 60) >= 1.0 ) {
                    min = parseInt(min);
                    min = min > 9 ? min : `0${min}`;
                    duration -= min * 60;
                } else {
                    min = "00";
                }

                sec = duration < 10 ? `0${duration}` : duration;
                return {
                    hour: hour,
                    min: min,
                    sec: sec,
                };
            },
            timer: function(  ) {
                let duration = parseInt(questionObject._duration - (Date.now() / 1000));
                const time = questionObject.durationToReadable(duration);
                $(".timer").html(`${time.hour}:${time.min}:${time.sec}`);
            }
        };

        $(document).ready(function() {
            $("#formCreateQuestion").submit(questionObject.put);
            questionObject.timer();
            setInterval(function() {
                questionObject.timer();
            }, 1000);

            let duration = {{ $exam->duration * 60 }};
            const time = questionObject.durationToReadable(duration);
            $(".timer-end").html(`${time.hour}:${time.min}:${time.sec}`);

            // $("#addChoices").click(questionObject.add);
        });
    </script>
@endsection