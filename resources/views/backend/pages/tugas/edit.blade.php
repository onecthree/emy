@extends('backend.layouts.app')
@section('title', 'Edit Tugas')

@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <h3>Edit Tugas</h3>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">Form Edit Tugas</div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('tugase.update', $tugas->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="tanggal_pembuatan" class="form-label">Tanggal Pembuatan</label>
                                        <input type="datetime-local" name="tanggal_pembuatan" class="form-control"
                                            value="{{ old('tanggal_pembuatan', \Carbon\Carbon::parse($tugas->tanggal_pembuatan)->format('Y-m-d\TH:i')) }}"
                                            required>
                                        @error('tanggal_pembuatan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="tanggal_pengiriman" class="form-label">Tanggal Pengiriman</label>
                                        <input type="datetime-local" name="tanggal_pengiriman" class="form-control"
                                            value="{{ old('tanggal_pengiriman', \Carbon\Carbon::parse($tugas->tanggal_pengiriman)->format('Y-m-d\TH:i')) }}"
                                            required>
                                        @error('tanggal_pengiriman')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="kelas_id" class="form-label">Kelas</label>
                                    <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror"
                                        id="kelas_id" required>
                                        @foreach ($kelas as $k)
                                            <option value="{{ $k->id }}"
                                                {{ $tugas->kelas_id == $k->id || old('kelas_id') == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kelas_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Daftar Tugas</label>
                                    <div id="todo-container">
                                        @foreach ($tugas->todoItems as $index => $item)
                                            <div class="input-group mb-2 todo-item">
                                                <input type="hidden" name="todo_items[{{ $index }}][id]"
                                                    value="{{ $item->id }}">
                                                <input type="text" name="todo_items[{{ $index }}][description]"
                                                    class="form-control" value="{{ $item->description }}" required>
                                                <div class="input-group-text">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="todo_items[{{ $index }}][completed]" value="1"
                                                        {{ $item->completed ? 'checked' : '' }}>
                                                </div>
                                                <button type="button" class="btn btn-danger remove-todo-item">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-success mt-2" id="add-todo-item">
                                        <i class="bi bi-plus"></i> Tambah Item
                                    </button>
                                    @error('todo_items')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="file" class="form-label">File Tugas</label>
                                    <input type="file" name="file"
                                        class="form-control @error('file') is-invalid @enderror" id="file">
                                    @if ($tugas->file)
                                        <div class="mt-2">
                                            <span>File saat ini: </span>
                                            <a href="{{ asset($tugas->file) }}" target="_blank"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-download"></i> Download
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" id="remove-file">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                            <input type="hidden" name="remove_file" id="remove-file-input" value="0">
                                        </div>
                                    @endif
                                    @error('file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP, RAR (max 5MB)
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('tugase.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Kembali
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .todo-item {
            transition: all 0.3s ease;
        }

        .remove-todo-item {
            transition: opacity 0.3s ease;
        }

        .form-check-input {
            cursor: pointer;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const todoContainer = document.getElementById('todo-container');
            const addButton = document.getElementById('add-todo-item');
            let itemCount = {{ count($tugas->todoItems) }};

            // Tambah item baru
            addButton.addEventListener('click', function() {
                const newItem = document.createElement('div');
                newItem.className = 'input-group mb-2 todo-item';
                newItem.innerHTML = `
                    <input type="hidden" name="todo_items[${itemCount}][id]" value="">
                    <input type="text" name="todo_items[${itemCount}][description]" class="form-control" required>
                    <div class="input-group-text">
                        <input class="form-check-input" type="checkbox" name="todo_items[${itemCount}][completed]" value="1">
                    </div>
                    <button type="button" class="btn btn-danger remove-todo-item">
                        <i class="bi bi-trash"></i>
                    </button>
                `;
                todoContainer.appendChild(newItem);
                itemCount++;
            });

            // Hapus item
            todoContainer.addEventListener('click', function(e) {
                if (e.target.closest('.remove-todo-item')) {
                    const item = e.target.closest('.todo-item');
                    item.style.opacity = '0';
                    setTimeout(() => item.remove(), 300);
                }
            });

            // Hapus file
            const removeFileBtn = document.getElementById('remove-file');
            if (removeFileBtn) {
                removeFileBtn.addEventListener('click', function() {
                    document.getElementById('remove-file-input').value = '1';
                    this.disabled = true;
                    this.innerHTML = '<i class="bi bi-check"></i> Akan dihapus';
                });
            }

            // Validasi tanggal pengiriman
            const tanggalPembuatan = document.getElementById('tanggal_pembuatan');
            const tanggalPengiriman = document.getElementById('tanggal_pengiriman');

            tanggalPembuatan.addEventListener('change', function() {
                tanggalPengiriman.min = this.value;
                if (tanggalPengiriman.value && tanggalPengiriman.value < this.value) {
                    tanggalPengiriman.value = '';
                }
            });
        });
    </script>
@endsection
