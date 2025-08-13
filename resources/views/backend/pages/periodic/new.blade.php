@php
    $request = request();
@endphp
@extends('backend.layouts.app')
@section('title', 'Kuis')
@section('content')
    <style type="text/css">
        #main {
            @if(! $request->get('periodic') )
            all: revert;
            height: 80vh;
            width: 90vw;
            margin-left: auto;
            margin-right: 0;
            margin-top: 1rem;
            margin-bottom: 1rem;
            @endif
        }

        .footer {
            width: 90vw;
            margin-left: auto;
            margin-right: 0;
        }

        h3, h5 {
            width: 500px;
        }

        h5 {
            font-weight: normal;
        }

        form {
            @if(! $request->get('periodic') )
            width: 500px;
            @else
            width: 600px;
            @endif
        }
    </style>
    <div id="main">
        @if(! $request->get('periodic') )
        <h3 class="mb-4">Konfigurasi Awal pada Aplikasi</h3>
        <h5 class="mb-4">Tahun atau periode ajaran perlu diatur terlebih dahulu sebelum melanjutkan aplikasi. Beberapa informasi terkait membutuhkan relasi tahun ajaran.</h5>
        @else
        <h3 class="mb-4" style="width: 100%;">Tutup Tahun Periodik Saat Ini ({{ $request->get('periodic')->readable() }})</h3>
        <h5 class="mb-4">Data yang terhubung dengan relasi tahun ajaran akan dibuat sebagai salinan dan data terakhir akan diperbarui sesuai tahun ajaran berikutnya.</h5>
        @endif
        <form>
            <fieldset>
                <legend>Tahun ajaran baru</legend>
                <div class="position-relative ms-3">
                    @csrf
                    <div class="position-relative mb-3">
                        <label class="form-label">Dari tahun</label>
                        <input class="form-control" type="text" name="from_year" placeholder="Contoh: 2025">
                        <small class="text-danger" id="from_year_notifier"></small>
                    </div>
                    <div class="position-relative mb-3">
                        <label class="form-label">Ke tahun</label>
                        <input class="form-control" type="text" name="to_year" placeholder="Contoh: 2026">
                        <small class="text-danger" id="to_year_notifier"></small>
                    </div>
                    <div class="position-relative d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">Atur Periode Tahun</button>
                    </div>
                </div>
            </fieldset>
        </form>
    </div>
    <script type="text/javascript">
        const reset = function( el ) {
            $(el).find(`small`).empty();
        };
        const error = function( el, label, message) {
            $(el).find(`#${label}_notifier`).html("");
            $(el).find(`#${label}_notifier`).addClass("text-danger");
            $(el).find(`#${label}_notifier`).html(message);
        };
        $(document).ready(function() {
            $("form").submit(function( e ) {
                e.preventDefault();

                $.ajax({
                    url: "/periodics/new",
                    type: "post",
                    data: $(this).serialize(),
                    success: function( response ) {
                        window.location.href = "/home";
                    },
                    error: function( response, status, xhr ) {
                        reset("form");
                        const json = response.responseJSON;
                        Object.keys(json.errors).forEach(( val ) => {
                            error("form", val, json.errors[val]);
                        });
                    },
                });
            });
        });
    </script>
@endsection