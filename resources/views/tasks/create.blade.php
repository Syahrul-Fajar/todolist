@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <!-- Header Form -->
            <div class="mb-4">
                <h2 class="fw-bold">{{ isset($task) ? 'Edit Tugas' : 'Buat Tugas Baru' }}</h2>
                <p class="text-muted">Isi detail tugas yang akan dikerjakan.</p>
            </div>

            <!-- Form Utama -->
            <form id="task-form" action="{{ isset($task) ? route('tasks.update', $task->id) : route('tasks.store') }}"
                method="POST">
                @csrf
                @if (isset($task))
                    @method('PUT')
                @endif

                <div class="row g-4">
                    <!-- Kolom Kiri -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold">Judul Tugas</label>
                            <input type="text" name="title" id="title" class="form-control"
                                value="{{ old('title', $task->title ?? '') }}"
                                placeholder="Contoh: Desain Ulang Halaman Landing" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" id="description" class="form-control" rows="8"
                                placeholder="Jelaskan detail tugas di sini..." required>{{ old('description', $task->description ?? '') }}</textarea>
                        </div>
                    </div>

                    <!-- Kolom Kanan -->
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="deadline" class="form-label fw-semibold">1. Pilih Deadline</label>
                            <input type="date" class="form-control" id="deadline" name="deadline"
                                value="{{ old('deadline') ? old('deadline') : (isset($task) ? \Carbon\Carbon::parse($task->deadline)->format('Y-m-d') : '') }}"
                                required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block mb-2">2. Pilih Prioritas</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="priority" id="priority_high"
                                    value="penting_sekali"
                                    {{ old('priority', $task->priority ?? '') == 'penting_sekali' ? 'checked' : '' }}
                                    required>
                                <label class="form-check-label" for="priority_high">Penting Sekali</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="priority" id="priority_medium"
                                    value="menengah"
                                    {{ old('priority', $task->priority ?? 'menengah') == 'menengah' ? 'checked' : '' }}>
                                <label class="form-check-label" for="priority_medium">Menengah</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="priority" id="priority_low"
                                    value="tidak_harus"
                                    {{ old('priority', $task->priority ?? '') == 'tidak_harus' ? 'checked' : '' }}>
                                <label class="form-check-label" for="priority_low">Tidak Harus</label>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">3. Status Awal</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="to_do"
                                    {{ old('status', $task->status ?? '') == 'to_do' ? 'selected' : '' }}>To Do</option>
                                <option value="in_progress"
                                    {{ old('status', $task->status ?? '') == 'in_progress' ? 'selected' : '' }}>In Progress
                                </option>
                                <option value="done"
                                    {{ old('status', $task->status ?? '') == 'done' ? 'selected' : '' }}>Done</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="assigned_to_user_id" class="form-label fw-semibold">Delegasikan kepada</label>
                            <select class="form-select" id="assigned_to_user_id" name="assigned_to_user_id">
                                <option value="">-- Tugaskan untuk Diri Sendiri --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('assigned_to_user_id', $task->assigned_to_user_id ?? '') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- ======================= PERUBAHAN DI SINI ======================= -->
        <div class="card-footer bg-transparent border-0 d-flex justify-content-between p-4">
            <!-- Tombol Kembali yang Baru -->
            <button type="button" onclick="history.back()" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </button>

            <!-- Tombol Aksi Utama -->
            <div>
                <a href="{{ route('tasks.index') }}" class="btn btn-light me-2">Batal</a>
                <button type="submit" class="btn btn-primary fw-semibold" form="task-form">Simpan Tugas</button>
            </div>
        </div>
        <!-- ===================== AKHIR PERUBAHAN ===================== -->
    </div>
@endsection
