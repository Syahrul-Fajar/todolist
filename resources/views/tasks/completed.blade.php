@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Arsip Tugas Selesai</h1>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Kembali ke Tugas Aktif</a>
    </div>

    @if ($tasks->isEmpty())
        <div class="alert alert-info">
            Belum ada tugas yang diselesaikan.
        </div>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Judul Tugas</th>
                    <th>Penanggung Jawab</th>
                    <th>Diselesaikan Pada</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr class="text-muted">
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->assignedTo->name ?? $task->user->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($task->completed_at)->format('d M Y, H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Tampilkan link paginasi --}}
        <div class="mt-3">
            {{ $tasks->links() }}
        </div>
    @endif
@endsection
