@extends('layouts.app')

@section('content')
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold">Dashboard</h2>
            <p class="text-muted">Selamat datang kembali, {{ Auth::user()->name }}! Berikut adalah ringkasan tugas-tugas
                kamu.</p>
        </div>
        <div class="d-flex align-items-center">
            <div class="input-group me-3" style="width: 250px;"><span class="input-group-text bg-white border-end-0"><i
                        class="bi bi-search"></i></span><input type="text" id="task-search-input"
                    class="form-control border-start-0" placeholder="Cari tugas..."></div>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary fw-semibold">+ Buat Tugas Baru</a>
        </div>
    </div>

    <!-- Kanban Board Container -->
    <div class="row g-4">
        @foreach (['to_do', 'in_progress', 'done'] as $status)
            <div class="col-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="text-capitalize fw-semibold">{{ str_replace('_', ' ', $status) }}</h5>
                    <span
                        class="badge bg-light text-dark rounded-pill">{{ isset($groupedTasks[$status]) ? $groupedTasks[$status]->count() : 0 }}</span>
                </div>

                <div class="list-group">
                    @if (isset($groupedTasks[$status]) && $groupedTasks[$status]->isNotEmpty())
                        @foreach ($groupedTasks[$status] as $task)
                            <div class="card mb-3 task-card">
                                <div class="card-body">
                                    @if ($status == 'done')
                                        {{-- Special view for cards in the DONE column --}}
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                @switch($task->priority)
                                                    @case('penting_sekali')
                                                        <span class="badge fw-medium"
                                                            style="background-color:#fecaca;color:#991b1b;">High</span>
                                                    @break

                                                    @case('menengah')
                                                        <span class="badge fw-medium"
                                                            style="background-color:#fed7aa;color:#9a3412;">Medium</span>
                                                    @break

                                                    @case('tidak_harus')
                                                        <span class="badge fw-medium"
                                                            style="background-color:#d1fae5;color:#065f46;">Low</span>
                                                    @break
                                                @endswitch
                                            </div>
                                        </div>
                                        <h6 class="card-title fw-semibold task-title">{{ $task->title }}</h6>
                                        <p class="card-text text-muted small task-description">
                                            {{ Str::limit($task->description, 90) }}</p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <div class="text-muted small"><i
                                                    class="bi bi-calendar-check me-1"></i>{{ \Carbon\Carbon::parse($task->deadline)->format('d M') }}
                                            </div>
                                            <form action="{{ route('tasks.archive', $task) }}" method="POST">@csrf
                                                @method('PATCH')<button type="submit" class="btn btn-sm btn-success"><i
                                                        class="bi bi-archive-fill me-1"></i> Arsipkan</button></form>
                                        </div>
                                    @else
                                        {{-- Normal view for cards in TO DO and IN PROGRESS --}}
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                @switch($task->priority)
                                                    @case('penting_sekali')
                                                        <span class="badge fw-medium"
                                                            style="background-color:#fecaca;color:#991b1b;">High</span>
                                                    @break

                                                    @case('menengah')
                                                        <span class="badge fw-medium"
                                                            style="background-color:#fed7aa;color:#9a3412;">Medium</span>
                                                    @break

                                                    @case('tidak_harus')
                                                        <span class="badge fw-medium"
                                                            style="background-color:#d1fae5;color:#065f46;">Low</span>
                                                    @break
                                                @endswitch
                                            </div>
                                            <div class="dropdown" style="position: relative; z-index: 2;"><button
                                                    class="btn btn-sm btn-light py-0 px-1 border-0" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class="bi bi-three-dots-vertical"></i></button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item"
                                                            href="{{ route('tasks.edit', $task) }}">Edit Tugas</a></li>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    @if ($task->status != 'to_do')
                                                        <li><button class="dropdown-item" type="submit"
                                                                form="form-to_do-{{ $task->id }}">Pindah ke To
                                                                Do</button></li>
                                                    @endif
                                                    @if ($task->status != 'in_progress')
                                                        <li><button class="dropdown-item" type="submit"
                                                                form="form-in_progress-{{ $task->id }}">Pindah ke In
                                                                Progress</button></li>
                                                    @endif
                                                    @if ($task->status != 'done')
                                                        <li><button class="dropdown-item" type="submit"
                                                                form="form-done-{{ $task->id }}">Pindah ke
                                                                Done</button></li>
                                                    @endif
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    <li><button type="submit" form="form-delete-{{ $task->id }}"
                                                            class="dropdown-item text-danger delete-task-btn">Hapus
                                                            Tugas</button></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <h6 class="card-title fw-semibold task-title">{{ $task->title }}</h6>
                                        <p class="card-text text-muted small task-description">
                                            {{ Str::limit($task->description, 90) }}</p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <div class="text-muted small"><i
                                                    class="bi bi-calendar-check me-1"></i>{{ \Carbon\Carbon::parse($task->deadline)->format('d M') }}
                                            </div>
                                            <div>
                                                @if ($task->assignedTo)
                                                    <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill"
                                                    title="Ditugaskan kepada: {{ $task->assignedTo->name }}">{{ substr($task->assignedTo->name, 0, 1) }}</span>@else<span
                                                        class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill"
                                                        title="Penanggung Jawab: {{ $task->user->name }}">{{ substr($task->user->name, 0, 1) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted p-4 border rounded-3 bg-light"><small>Tidak ada tugas di
                                sini.</small></div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Hidden Forms -->
    @if (!$groupedTasks->isEmpty())
        @foreach ($groupedTasks->flatten() as $task)
            <form id="form-to_do-{{ $task->id }}" action="{{ route('tasks.updateStatus', $task) }}" method="POST">
                @csrf @method('PATCH')<input type="hidden" name="status" value="to_do"></form>
            <form id="form-in_progress-{{ $task->id }}" action="{{ route('tasks.updateStatus', $task) }}"
                method="POST">@csrf @method('PATCH')<input type="hidden" name="status" value="in_progress"></form>
            <form id="form-done-{{ $task->id }}" action="{{ route('tasks.updateStatus', $task) }}" method="POST">
                @csrf @method('PATCH')<input type="hidden" name="status" value="done"></form>
            <form id="form-delete-{{ $task->id }}" action="{{ route('tasks.destroy', $task) }}" method="POST">@csrf
                @method('DELETE')</form>
        @endforeach
    @endif
@endsection

@push('scripts')
    <!-- Live Search & SweetAlert2 Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Live Search Logic
            const searchInput = document.getElementById('task-search-input');
            if (searchInput) {
                const taskCards = document.querySelectorAll('.task-card');
                searchInput.addEventListener('keyup', function(event) {
                    const searchTerm = event.target.value.toLowerCase();
                    taskCards.forEach(card => {
                        const title = card.querySelector('.task-title').textContent.toLowerCase();
                        const description = card.querySelector('.task-description').textContent
                            .toLowerCase();
                        if (title.includes(searchTerm) || description.includes(searchTerm)) {
                            card.style.display = '';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            }

            // SweetAlert2 Confirmation Logic
            const deleteButtons = document.querySelectorAll('.delete-task-btn');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(event) {
                    event.preventDefault();
                    const formId = this.getAttribute('form');
                    const form = document.getElementById(formId);
                    Swal.fire({
                        title: 'Anda yakin?',
                        text: "Tugas yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush
