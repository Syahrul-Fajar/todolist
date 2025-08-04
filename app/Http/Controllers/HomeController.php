<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Tampilkan dashboard aplikasi yang sudah dimodernisasi.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // === 1. Query Dasar untuk Tugas ===
        $query = Task::query()->with(['user', 'assignedTo']);

        // === 2. Filter Berdasarkan Hak Akses (Sama seperti di TaskController) ===
        if (Gate::denies('view-all-tasks')) {
            $userId = auth()->id();
            $query->where(function ($q) use ($userId) {
                $q->where('user_id', $userId)
                    ->orWhere('assigned_to_user_id', $userId);
            return redirect()->route('tasks.index');
            });
        }

        // === 3. Ambil HANYA tugas yang belum selesai DAN akan jatuh tempo ===
        $upcomingTasks = $query
            ->whereNull('completed_at') // Hanya yang belum selesai
            ->whereBetween('deadline', [Carbon::now()->startOfDay(), Carbon::now()->addDays(3)->endOfDay()]) // Jatuh tempo hari ini s/d 3 hari ke depan
            ->orderBy('deadline', 'asc') // Urutkan dari yang paling mendesak
            ->get();

        // === 4. Kelompokkan hasilnya berdasarkan prioritas untuk ditampilkan di view ===
        $groupedTasksByPriority = $upcomingTasks->groupBy('priority');

        // Definisikan urutan prioritas untuk ditampilkan di view
        $priorities = ['penting_sekali', 'menengah', 'tidak_harus'];

        return view('home', compact('groupedTasksByPriority', 'priorities'));
    }
}
