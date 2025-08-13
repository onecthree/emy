@extends('backend.layouts.app')
@section('title', 'Tugas')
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
        .todo-item {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }
        .todo-item .status {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            margin-right: 8px;
            flex-shrink: 0;
        }
        .todo-item .completed {
            background-color: #28a745;
        }
        .todo-item .pending {
            background-color: #ffc107;
            border: 1px solid #e0a800;
        }
        .todo-list {
            max-height: 120px;
            overflow-y: auto;
            padding-right: 8px;
        }
        .todo-list::-webkit-scrollbar {
            width: 4px;
        }
        .todo-list::-webkit-scrollbar-thumb {
            background-color: #ddd;
            border-radius: 2px;
        }
    </style>
    <div id="main">
        <h2 class="page-title mb-4">Tugas</h2>
        <div class="table-exams">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Kelas</th>
                        <th scope="col">Daftar Pekerjaan</th>
                        <th scope="col">File</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center p-3">Memuat...</td>
                    </tr>
                </tbody>
            </table>
            <div class="table-pagination">
                <div class="data-count">
                    Menampilkan 0 - 0 dari 0 data
                </div>
                <div class="d-flex flex-direction-row gap-2">
                    <a href="/tasks?page=1" class="btn btn-primary disabled back" disabled>Kembali</a>
                    <div class="page-buttons">
                        <button class="btn btn-primary">1</button>
                    </div>
                    <a href="/tasks?page=2" class="btn btn-primary disabled next" disabled>Berikut</a>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            loadTasks();

            function loadTasks(page = 1) {
                $.ajax({
                    url: '/tasks?page=' + page,
                    type: 'get',
                    headers: {
                        "content-type": "application/json",
                    },
                    success: function(response) {
                        const data = response.data;
                        const pagination = response.pagination;
                        let rows = "";

                        if(data.length) {
                            data.forEach((task, index) => {
                                // Format file link
                                const fileLink = task.file_link ?
                                    `<a href="${task.file_link}" class="btn btn-sm btn-outline-primary" download>
                                        <i class="bi bi-download"></i> Download
                                    </a>` :
                                    '<span class="text-muted">Tidak ada file</span>';

                                // Format todo items
                                let todoItemsHtml = '<div class="todo-list">';
                                if (task.todo_items && task.todo_items.length > 0) {
                                    task.todo_items.forEach((todo, idx) => {
                                        const maxLength = 50;
                                        const description = todo.description.length > maxLength ?
                                            todo.description.substring(0, maxLength) + '...' :
                                            todo.description;

                                        todoItemsHtml += `  
                                            <div class="todo-item">
                                                <span class="status ${todo.completed ? 'completed' : 'pending'}"></span>
                                                <span title="${todo.description}" ${todo.completed ? 'style="text-decoration: line-through;"' : ''}>
                                                    ${description}
                                                </span>
                                            </div>
                                        `;
                                    });
                                } else {
                                    todoItemsHtml += '<div class="text-muted">Tidak ada daftar pekerjaan</div>';
                                }
                                todoItemsHtml += '</div>';

                                // Format dates
                                const pembuatanDate = new Date(task.tanggal_pembuatan);
                                const pengirimanDate = new Date(task.tanggal_pengiriman);
                                const options = { day: '2-digit', month: 'short', year: 'numeric' };
                                const formattedPembuatan = pembuatanDate.toLocaleDateString('id-ID', options);
                                const formattedPengiriman = pengirimanDate.toLocaleDateString('id-ID', options);

                                rows += `
                                <tr>
                                    <th scope="row">${index + 1}</th>
                                    <td>
                                        <div><strong>Dibuat:</strong> ${formattedPembuatan}</div>
                                        <div><strong>Deadline:</strong> ${formattedPengiriman}</div>
                                    </td>
                                    <td>${task.kelas_nama}</td>
                                    <td>${todoItemsHtml}</td>
                                    <td>${fileLink}</td>
                                </tr>
                                `;
                            });
                        } else {
                            rows = `
                            <tr>
                                <td colspan="5" class="text-center p-3">Tidak ada data</td>
                            </tr>
                            `;
                        }

                        $("table tbody").html(rows);

                        // Update pagination info
                        const start = ((pagination.current_page - 1) * pagination.per_page) + 1;
                        const end = Math.min(pagination.current_page * pagination.per_page, pagination.total);

                        $(".data-count").text(
                            `Menampilkan ${start} - ${end} dari ${pagination.total} data`
                        );

                        // Update pagination buttons
                        $(".page-buttons").html(`
                            <button class="btn btn-primary">${pagination.current_page}</button>
                        `);

                        // Enable/disable previous button
                        if(pagination.current_page > 1) {
                            $(".back").removeClass("disabled").attr("disabled", false)
                                .attr("href", `/tasks?page=${pagination.current_page - 1}`);
                        } else {
                            $(".back").addClass("disabled").attr("disabled", true);
                        }

                        // Enable/disable next button
                        if(pagination.current_page * pagination.per_page < pagination.total) {
                            $(".next").removeClass("disabled").attr("disabled", false)
                                .attr("href", `/tasks?page=${pagination.current_page + 1}`);
                        } else {
                            $(".next").addClass("disabled").attr("disabled", true);
                        }
                    },
                    error: function(response) {
                        console.error("Error loading tasks:", response);
                        $("table tbody").html(`
                            <tr>
                                <td colspan="5" class="text-center p-3 text-danger">
                                    Gagal memuat data. Silakan coba lagi.
                                </td>
                            </tr>
                        `);
                    }
                });
            }

            // Handle pagination clicks
            $(document).on('click', '.back, .next', function(e) {
                e.preventDefault();
                if($(this).hasClass('disabled')) return;

                const url = new URL($(this).attr('href'));
                const page = url.searchParams.get('page');
                loadTasks(page);
            });
        });
    </script>
@endsection
