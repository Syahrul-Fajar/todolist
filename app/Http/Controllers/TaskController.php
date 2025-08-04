<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use App\Notifications\TaskAssigned;

class TaskController extends Controller
{
    /**
     * Display the main dashboard of UNCOMPLETED tasks.
     */
    public function index()
    {
        $query = Task::query()->with(['user', 'assignedTo']);

        if (Gate::denies('view-all-tasks')) {
            $userId = auth()->id();
            $query->where(function ($q) use ($userId) {
                $q->where('user_id', $userId)
                    ->orWhere('assigned_to_user_id', $userId);
            });
        }

        $query->whereNull('completed_at');
        $tasks = $query->orderBy('deadline', 'asc')->get();
        $groupedTasks = $tasks->groupBy('status');
        $statuses = ['to_do', 'in_progress', 'done'];

        return view('tasks.index', compact('groupedTasks', 'statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('id', '!=', auth()->id())->get();
        return view('tasks.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'priority' => 'required|in:penting_sekali,menengah,tidak_harus',
            'status' => 'required|in:to_do,in_progress,done',
            'assigned_to_user_id' => 'nullable|exists:users,id',
        ]);

        $validatedData['user_id'] = auth()->id();
        $task = Task::create($validatedData);

        if ($task->assigned_to_user_id) {
            $assignedUser = User::find($task->assigned_to_user_id);
            if ($assignedUser) {
                $assignedUser->notify(new TaskAssigned($task));
            }
        }
        return redirect()->route('tasks.index')->with('success', 'Tugas baru berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        $users = User::where('id', '!=', auth()->id())->get();
        return view('tasks.edit', compact('task', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'priority' => 'required|in:penting_sekali,menengah,tidak_harus',
            'status' => 'required|in:to_do,in_progress,done',
            'assigned_to_user_id' => 'nullable|exists:users,id',
        ]);
        $task->update($validatedData);
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Update only the status of a task.
     */
    public function updateStatus(Request $request, Task $task)
    {
        $this->authorize('update', $task);
        $validated = $request->validate([
            'status' => 'required|in:to_do,in_progress,done',
        ]);
        $task->update(['status' => $validated['status']]);
        return redirect()->route('tasks.index')->with('success', 'Status tugas berhasil diperbarui!');
    }

    /**
     * NEW METHOD: Archive a task.
     */
    public function archive(Task $task)
    {
        $this->authorize('update', $task);
        $task->update(['completed_at' => now()]);
        return redirect()->route('tasks.index')->with('success', 'Tugas telah berhasil diarsipkan!');
    }

    /**
     * Display a listing of COMPLETED/ARCHIVED tasks.
     */
    public function completedIndex()
    {
        $query = Task::query()->with(['user', 'assignedTo']);

        if (Gate::denies('view-all-tasks')) {
            $userId = auth()->id();
            $query->where(function ($q) use ($userId) {
                $q->where('user_id', $userId)
                    ->orWhere('assigned_to_user_id', $userId);
            });
        }

        $tasks = $query->whereNotNull('completed_at')
            ->orderBy('completed_at', 'desc')
            ->paginate(15);

        return view('tasks.completed', compact('tasks'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus!');
    }
}
