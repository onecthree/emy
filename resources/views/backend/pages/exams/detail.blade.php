@php
	$request = request();
@endphp
@extends('backend.layouts.app')
@section('title', "Detail Tugas - {$exam->getTitle()}")
@section('content')
<style type="text/css">
	.container {
		display: flex;
		justify-content: space-between;
		width: 100%;
	}

	.left-container {
		width: 43%;
	}

	.right-container {
		width: 57%;
	}

	.t-table {
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		font-size: 1.3rem;
		gap: .25rem;
	}

	.incol {
		display: flex;
		flex-direction: row;
		gap: .5rem;
	}

	.inrow {
		display: flex;
		flex-direction: row;
	}

	.in-left {
		width: 35%;
	}

	.in-right {
		width: 65%;
	}
</style>
<div id="main">
	<h2 class="mb-4">Detail Tugas</h2>    
	<div class="container">
		<div class="left-container">
			<h4 class="mb-3">Info tugas</h4>
			<div class="t-table">
				<span class="inrow">
					<span class="in-left">Judul</span>
					<span class="in-right incol"><span>:</span><span>{{ $exam->getTitle() }}</span></span>
				</span>
				<span class="inrow">
					<span class="in-left">Tipe tugas</span>
					<span class="in-right incol"><span>:</span><span>{{ $exam->type ?? 'Kuis' }}</span></span>
				</span>
				<span class="inrow">
					<span class="in-left">Dari kuis</span>
					<span class="in-right incol"><span>:</span><span>{{ $exam->quiz->title }}</span></span>
				</span>
				<span class="inrow">
					<span class="in-left">Dibuat oleh</span>
					<span class="in-right incol"><span>:</span><span>{{ $exam->user->name }}</span></span>
				</span>
				<span class="inrow">
					<span class="in-left">Dibuat pada</span>
					<span class="in-right incol"><span>:</span><span>{{ $exam->created_at->format('d/m/Y, H:i:s A') }}</span></span>
				</span>
				<span class="inrow">
					<span class="in-left">Tugas dimulai</span>
					<span class="in-right incol"><span>:</span><span>{{ $exam->started_at->format('d/m/Y, H:i:s A') }}</span></span>
				</span>
				<span class="inrow">
					<span class="in-left">Tugas selesai</span>
					<span class="in-right incol"><span>:</span><span>{{ $exam->finished_at?->format('d/m/Y, H:i:s A') ?? '-' }}</span></span>
				</span>
			</div>
		</div>
		<div class="right-container">
			<h4 class="mb-3">Info partisipan</h4>
			<table class="table">
				<tr>
					<th>No.</th>
					<th>NISN</th>
					<th>Nama lengkap</th>
					<th>Waktu mulai</th>
					<th>Waktu kumpul</th>
					<th></th>
				</tr>
				@foreach( $siswas as $index => $siswa )
				<tr>
					<td>{{ $index + 1 }}</td>
					<td>{{ $siswa->nisn }} </td>
					<td>{{ $siswa->user->name }}</td>
					<td>{{ $examGuests[$index]?->started_at?->format('H:i:s A') ?? 'Belum dimulai' }}</td>
					<td>{{ $examGuests[$index]?->finished_at?->format('H:i:s A') ?? 'Belum dikumpul' }}</td>
					@if( $examGuests[$index] !== null )
						<td><a href="/exams/{{ $exam->unique }}/monitor/{{ $siswa->id }}" class="btn btn-primary">Monitor</a></td>
					@else
						<td></td>
					@endif
				</tr>
				@endforeach
			</table>
		</div>
		</div>
	</div>
</div>
@endsection