@extends('backend.layouts.app')
@section('title', 'Daftar Tugas')

@section('content')
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>

        <div class="page-heading">
            <div class="d-flex justify-content-between align-items-center">
                <h3>Daftar Tugas</h3>
                @if (in_array(auth()->user()->role, ['admin', 'Super Admin', 'guru']))
                    <a href="{{ route('tugase.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Tugas
                    </a>
                @endif
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-12">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-body">
                            @if ($tugas->isEmpty())
                                <div class="alert alert-info text-center">
                                    <i class="bi bi-info-circle"></i> Belum ada data tugas
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="5%">#</th>
                                                <th>Kelas</th>
                                                <th>Tanggal</th>
                                                <th>Todo Items</th>
                                                <th>File</th>
                                                <th width="15%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($tugas as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <strong>{{ $item->kelas->nama ?? 'Kelas Tidak Diketahui' }}</strong>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-column">
                                                            <small>Dibuat:
                                                                {{ date('d M Y, H:i', strtotime($item->tanggal_pembuatan)) }}</small>
                                                            <small>Deadline:
                                                                {{ date('d M Y, H:i', strtotime($item->tanggal_pengiriman)) }}</small>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <ul class="list-unstyled mb-0">
                                                            @foreach ($item->todoItems->take(3) as $todo)
                                                                <li class="d-flex align-items-center mb-1">
                                                                    @if ($todo->completed)
                                                                        <i
                                                                            class="bi bi-check-circle-fill text-success me-2"></i>
                                                                        <del>{{ $todo->description }}</del>
                                                                    @else
                                                                        <i class="bi bi-circle text-secondary me-2"></i>
                                                                        {{ $todo->description }}
                                                                    @endif
                                                                </li>
                                                            @endforeach
                                                            @if ($item->todoItems->count() > 3)
                                                                <li class="text-muted">
                                                                    +{{ $item->todoItems->count() - 3 }} item lainnya...
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </td>
                                                    <td>
                                                        @if ($item->file)
                                                            <a href="{{ asset($item->file) }}" target="_blank"
                                                                class="btn btn-sm btn-outline-primary"
                                                                data-bs-toggle="tooltip" title="Download File">
                                                                <i class="bi bi-download"></i>
                                                            </a>
                                                        @else
                                                            <span class="badge bg-secondary">Tidak ada file</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            <a href="{{ route('tugase.edit', $item->id) }}"
                                                                class="btn btn-sm btn-warning" data-bs-toggle="tooltip"
                                                                title="Edit">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            <form action="{{ route('tugase.destroy', $item->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    data-bs-toggle="tooltip" title="Hapus"
                                                                    onclick="return confirm('Yakin ingin menghapus tugas ini?')">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .badge {
            font-weight: 500;
        }

        .list-unstyled li {
            line-height: 1.6;
        }
    </style>
@endsection

@section('scripts')
    <script>
        // Inisialisasi tooltip
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endsection
