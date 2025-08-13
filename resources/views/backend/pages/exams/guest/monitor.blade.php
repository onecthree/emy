@php
use App\Enums\QuizType;
$usrMultipleChoice = [];
$actMultipleChoice = [];
@endphp
@extends('backend.layouts.app')
@section('title', "Monitor Siswa - {$siswa->user->name} • {$exam->getTitle()}")
@section('content')
<style type="text/css">
	table tr {
		height: 3rem;
	}

	table .col-no {
		text-align: center;
		width: 3rem;
	}

	.quest-grid {
		display: grid;
		grid-template-columns: auto auto;
	}

	.quest-box {
		margin-top: 1rem;
	}

	.quest-box h5 {
		margin-top: 1rem;
		width: 90%;
	}

	.quest-box p {
		font-size: 1.25rem;
		max-width: 90%;
	}

	.left-ans {
		display: flex;
		flex-direction: column;
		gap: .5rem;
		background: rgba(0, 0, 0, .05);
		padding: .7rem;
		min-width: 90%;
		max-width: fit-content;
		border-radius: 8px;
		font-weight: 600;
		margin-bottom: 1rem;
	}

	.left-ans-answer {
		background: rgba(0, 0, 0, .13);
	}

	.right-ans {
		width: 50%;
	}

	.answered {
		display: flex;
		flex-direction: column;
	}

	.correction {
		font-size: 1rem;
	}
</style>
<div id="main">
    <h4 class="mb-3 d-flex flex-direction-row justify-content-between" style="width: 95%;">
    	<span>Monitor Siswa - {{ $siswa->user->name }}</span>
    	@if( $examGuest->finished_at || $examGuest->exam->finished_at )
    	<div>
	    	<button type="button" class="btn btn-secondary" onclick="javascript:monitor.fill();">Koreksi Otomatis</button>
	    	<button type="button" class="btn btn-primary" onclick="javascript:monitor.put();">{{ $examGuest->corrections ?? 0 ? 'Ubah Nilai' : 'Input Nilai' }}</button>
    	</div>
    	@endif
    </h4>
    <h5 class="text-muted d-flex flex-direction-row justify-content-between" style="width: 95%;">
    	<span>Tugas "{{ $exam->getTitle() }}" - Tipe: {{ $exam->quiz->typeable() }}</span>
    	@if( $examGuest->finished_at || $examGuest->exam->finished_at )
    	<span>Nilai: {{ $examGuest->score !== null ? $examGuest->score.'/100' : 'belum dikoreksi' }}</span>
    	@endif
    </h5>
    <span><b>Perhatian:</b> Input nilai baru bisa dilakukan bila tugas telah dihentikan.</span>
    <div class="quest-grid">
	@if( $exam->quiz->type === QuizType::Essay )
    	@foreach( $exam->quiz->questions as $index => $question )
			<div class="quest-box" id="question_{{ $question->no }}">
		    	<h5 class="d-flex justify-content-between">
		    		<span>Soal {{ $question->no }}</span>
		    		<span class="d-flex flex-direction-row gap-3 correction">
						<div class="form-check">
							<input class="form-check-input" autocomplete="off" name="answer_true_{{ $question->id }}" type="checkbox" value="{{ $question->id }}" id="answer_true_{{ $question->id }}" data-ctype="1" data-no="{{ $question->no }}" data-index="{{ $index }}"{{ ($examGuest->corrections[$index] ?? 0) === 1 ? ' checked' : '' }}>
							<label class="form-check-label" for="answer_true_{{ $question->id }}">
							Benar
							</label>
						</div>
						<div class="form-check">
							<input class="form-check-input" autocomplete="off" name="answer_false_{{ $question->id }}" type="checkbox" value="{{ $question->id }}" id="answer_false_{{ $question->id }}" data-ctype="0" data-no="{{ $question->no }}" data-index="{{ $index }}"{{ ($examGuest->corrections[$index] ?? 1) === 0 ? ' checked' : '' }}>
							<label class="form-check-label" for="answer_false_{{ $question->id }}">
							Salah
							</label>
						</div>
		    		</span>
		    	</h5>
		    	<p>{{ $question->question }}</p>
		    	<div class="answered">
		    		<div class="left-ans">
		    			<b>Siswa menjawab:</b>
		    			<span>{{ $answers[$index]?->essay_answer ?? 'Belum dijawab' }}</span>
		    		</div>
		    		<div class="left-ans left-ans-answer">
		    			<b>Kunci jawaban:</b>
		    			<span>{{ $question->essay_answer ?? 'Belum dijawab' }}</span>
		    		</div>
		    	</div>
		    </div>
		  @endforeach
	@elseif( $exam->quiz->type === QuizType::MultipleChoice )
    	@foreach( $exam->quiz->questions as $index => $question )
			<div class="quest-box" id="question_{{ $question->no }}">
		    	<h5 class="d-flex justify-content-between">
		    		<span>Soal {{ $question->no }}</span>
		    		<span class="d-flex flex-direction-row gap-3 correction">
						<div class="form-check correct-right">
							<input class="form-check-input" autocomplete="off" name="answer_true_{{ $question->id }}" type="checkbox" value="{{ $question->id }}" id="answer_true_{{ $question->id }}" data-index="{{ $index }}" data-no="{{ $question->no }}" data-ctype="1"{{ ($examGuest->corrections[$index] ?? 0) === 1 ? ' checked' : '' }}>
							<label class="form-check-label" for="answer_true_{{ $question->id }}">
							Benar
							</label>
						</div>
						<div class="form-check correct-wrong">
							<input class="form-check-input" autocomplete="off" name="answer_false_{{ $question->id }}" type="checkbox" value="{{ $question->id }}" id="answer_false_{{ $question->id }}" data-index="{{ $index }}" data-no="{{ $question->no }}" data-ctype="0"{{ ($examGuest->corrections[$index] ?? 1) === 0 ? ' checked' : '' }}>
							<label class="form-check-label" for="answer_false_{{ $question->id }}">
							Salah
							</label>
						</div>
		    		</span>
		    	</h5>
		    	<p>{{ $question->question }}</p>
	    		@php
	    		$answer = null;
	    		$alphabetAnswer = null;
	    		$actualAnswer = null;
	    		if( $answers[$index]?->multiple_choice_answer !== null ) 
	    			$answer = $question->multiple_choice_answer[$answers[$index]->multiple_choice_answer];
	    		if( $question->multiple_choice_answered !== null ) 
	    			$actualAnswer = $question->multiple_choice_answer[$question->multiple_choice_answered];
	    		@endphp
		    	<div class="answered">
					<div class="left-ans">
						<b>Opsi jawaban:</b>
						@foreach( $question->multiple_choice_answer as $key => $option )
						@if( $actualAnswer === $option )
							@php $actMultipleChoice []= $question->multiple_choice_answered @endphp
							<b>{{ chr($key + 65) }}. {{ $option }}</b>
						@else
							<span>{{ chr($key + 65) }}. {{ $option }}</span>
						@endif
						@if( $option === $answer )
							@php 
								$usrMultipleChoice []= $key;
								$alphabetAnswer = chr($key + 65); 
							@endphp
						@endif
						@endforeach
						<span style="margin-left: auto; margin-right: 0;">Siswa memilih: <b>{{ $alphabetAnswer ?? 'Belum memilih' }}</b></span>
					</div>
		    	</div>
		    </div>
		@endforeach
	@endif
	</div>
	<script type="text/javascript">
		const monitor = {
			@if( $exam->quiz->type === QuizType::MultipleChoice )
			_multiple_choice_usr_answer: {!! json_encode($usrMultipleChoice) !!},
			_multiple_choice_act_answer: {!! json_encode($actMultipleChoice) !!},
			@endif
			_total_questions: {{ $exam->quiz->total_questions }},
			_corrections: {{ $examGuest->corrections ? json_encode($examGuest->corrections) : '[]' }},
			__init: function() {
				if(! monitor._corrections ) {
					for( let i = 0; i < monitor._total_questions; i += 1 ) {
						monitor._corrections.push(-1);
					}
				}

				$('input[type=checkbox]').change(function(){
					const index = $(this).attr("data-index");
					const ctype = $(this).attr("data-ctype");

					const no = $(this).attr("data-no");

			        if (this.checked) {
						$(`#question_${no} input`).prop("checked", false);
						if( ctype == 1 ) {
							monitor._corrections[parseInt(index)] = 1;
						} else
						if( ctype == 0 ) {
							monitor._corrections[parseInt(index)] = 0;
						}

						$(this).prop("checked", true);
					} else {
						monitor._corrections[parseInt(index)] = -1;
					}
				});
			},
			fill: function() {
				const max = {{ $exam->quiz->total_questions }};
				$("input[type=checkbox]").prop("checked", false);
				for( let i = 1; i <= max; i += 1 ) {
					const el = $(`#question_${i}`);
					const usr = monitor._multiple_choice_usr_answer;
					const act = monitor._multiple_choice_act_answer;
					if( usr[i-1] === act[i-1] ) {
						monitor._corrections[i-1] = 1;
						el.find(".correct-right input").prop("checked", true);
					} else {
						monitor._corrections[i-1] = 0;
						el.find(".correct-wrong input").prop("checked", true);
					}
				}
			},
			put: function() {
				if( monitor._corrections.indexOf(-1) > -1 ) {
					return alert("Pastikan semua soal sudah terkoreksi");
				}

				$.ajax({
					type: "put",
					data: `_token={{ csrf_token() }}&corrections=${JSON.stringify(monitor._corrections)}`,
					success: function( response, status, xhr ) {
						window.location.reload();
					},
					error: function( response ) {
						const errors = response.responseJSON.errors;
						Object.values(errors).forEach( val => alert(val));
					},
				})
			},
		};
		$(document).ready(function() {
			monitor.__init();
		});
	</script>
</div>
@endsection