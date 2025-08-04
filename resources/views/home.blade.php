@extends('layouts.app')

@section('content')
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Header Dashboard --}}
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-slate-800">Dashboard</h1>
            <p class="text-slate-500 mt-1">Selamat datang kembali, {{ Auth::user()->name }}! Berikut adalah tugas-tugas
                mendesakmu.</p>
        </header>

        {{-- Konten Utama Dashboard --}}
        <div class="space-y-8">

            @foreach ($priorities as $priority)
                @php
                    $priorityTitle = ucfirst(str_replace('_', ' ', $priority));
                    $tasksInGroup = $groupedTasksByPriority[$priority] ?? collect();
                    $priorityClass = '';
                    switch ($priority) {
                        case 'penting_sekali':
                            $priorityClass = 'high';
                            break;
                        case 'menengah':
                            $priorityClass = 'medium';
                            break;
                        case 'tidak_harus':
                            $priorityClass = 'low';
                            break;
                    }
                @endphp

                <div>
                    {{-- Judul Grup Prioritas --}}
                    <div class="flex items-center mb-3">
                        <span class="w-3 h-3 rounded-full bg-priority-{{ $priorityClass }}-bg mr-3"></span>
                        <h2 class="text-xl font-bold text-slate-700">{{ $priorityTitle }}</h2>
                    </div>

                    {{-- Daftar Tugas atau Pesan Kosong --}}
                    <div class="bg-white rounded-xl shadow-sm">
                        @if ($tasksInGroup->isNotEmpty())
                            <ul class="divide-y divide-slate-200">
                                @foreach ($tasksInGroup as $task)
                                    <li class="flex items-center justify-between p-4 hover:bg-slate-50 transition-colors">
                                        <div class="flex-grow">
                                            <a href="{{ route('tasks.edit', $task) }}"
                                                class="font-semibold text-slate-800 hover:text-brand-primary">{{ $task->title }}</a>
                                            <p class="text-sm text-slate-500">{{ Str::limit($task->description, 70) }}</p>
                                        </div>
                                        <div class="flex items-center space-x-6 ml-4 text-sm flex-shrink-0">
                                            <div class="flex items-center" title="Penanggung Jawab">
                                                <i class="bi bi-person-check-fill text-slate-400 mr-2"></i>
                                                @if ($task->assignedTo)
                                                    <div class="w-7 h-7 flex items-center justify-center bg-blue-200 text-blue-700 font-bold rounded-full text-xs"
                                                        title="{{ $task->assignedTo->name }}">
                                                        {{ substr($task->assignedTo->name, 0, 1) }}</div>
                                                @else
                                                    <div class="w-7 h-7 flex items-center justify-center bg-slate-200 text-slate-700 font-bold rounded-full text-xs"
                                                        title="{{ $task->user->name }}">
                                                        {{ substr($task->user->name, 0, 1) }}</div>
                                                @endif
                                            </div>
                                            <div class="flex items-center font-medium @if (Carbon\Carbon::parse($task->deadline)->isToday()) text-red-600 @elseif(Carbon\Carbon::parse($task->deadline)->isTomorrow()) text-amber-600 @else text-slate-600 @endif"
                                                title="Jatuh Tempo">
                                                <i class="bi bi-calendar-event text-slate-400 mr-2"></i>
                                                <span>{{ Carbon\Carbon::parse($task->deadline)->diffForHumans() }}</span>
                                            </div>
                                            <a href="{{ route('tasks.edit', $task) }}"
                                                class="text-slate-400 hover:text-brand-primary" title="Edit Tugas">
                                                <i class="bi bi-pencil-square text-lg"></i>
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="p-6 text-center text-slate-500">
                                <p>Tidak ada tugas mendesak dengan prioritas ini. Kerja bagus!</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            @if ($groupedTasksByPriority->flatten()->isEmpty())
                <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                    <div class="text-5xl text-green-500 mb-4"><i class="bi bi-check2-circle"></i></div>
                    <h3 class="text-xl font-bold text-slate-800">Semua Aman!</h3>
                    <p class="text-slate-500 mt-2">Tidak ada tugas yang akan jatuh tempo dalam 3 hari ke depan.</p>
                    <a href="{{ route('tasks.create') }}"
                        class="mt-6 inline-flex items-center justify-center px-5 py-2.5 bg-brand-primary text-white font-semibold rounded-lg shadow-sm hover:bg-indigo-700 transition-colors">
                        Buat Tugas Baru
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
