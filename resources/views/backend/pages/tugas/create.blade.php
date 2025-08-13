@extends('backend.layouts.app')
@section('title', 'Tambah Tugas')

@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Tambah Tugas</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Form Tambah Tugas</div>

                        <div class="card-body">
                            <form method="POST" action="{{ route('tugase.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="form-group mb-3">
                                    <label for="tanggal_pembuatan">Tanggal Pembuatan</label>
                                    <input type="datetime-local" name="tanggal_pembuatan" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="tanggal_pengiriman">Tanggal Pengiriman</label>
                                    <input type="datetime-local" name="tanggal_pengiriman" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="kelas_id">Kelas</label>
                                    <select class="form-control" id="kelas_id" name="kelas_id" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach ($kelas as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="file">File Tugas</label>
                                    <input type="file" class="form-control" id="file" name="file">
                                    <small class="text-muted">Format: PDF, DOC, DOCX, XLS, XLSX</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Daftar Tugas</label>
                                    <div id="todo-container">
                                        <div class="input-group mb-2">
                                            <input type="text" name="todo_items[]" class="form-control"
                                                placeholder="Tulis item Tugas">
                                            <button type="button" class="btn btn-success add-todo-item">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <small class="text-muted">Tekan tombol + untuk menambah item</small>
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('tugase.index') }}" class="btn btn-secondary">Kembali</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('todo-container');
            const addButton = document.querySelector('.add-todo-item');

            // Tambah item baru
            addButton.addEventListener('click', function() {
                const newItem = document.createElement('div');
                newItem.className = 'input-group mb-2';
                newItem.innerHTML = `
            <input type="text" name="todo_items[]" class="form-control" placeholder="Tulis item pekerjaan">
            <button type="button" class="btn btn-danger remove-todo-item">
                <i class="bi bi-trash"></i>
            </button>
        `;
                container.appendChild(newItem);
            });

            // Hapus item
            container.addEventListener('click', function(e) {
                if (e.target.closest('.remove-todo-item')) {
                    e.target.closest('.input-group').remove();
                }
            });
        });
    </script>

    <style>
        .todo-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }

        .todo-item input[type="checkbox"] {
            margin-right: 10px;
        }
    </style>

@endsection
