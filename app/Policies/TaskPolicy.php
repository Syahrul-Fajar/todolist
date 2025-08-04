<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    /**
     * Perform pre-authorization checks.
     * Jika user adalah admin, izinkan semua aksi.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->is_admin) {
            return true;
        }
        return null; // Jika bukan admin, lanjutkan ke pengecekan method di bawah
    }

    /**
     * Determine whether the user can view any models.
     * Method ini tidak kita gunakan karena logikanya custom di controller
     */
    public function viewAny(User $user): bool
    {
        return true; // Semua user boleh melihat halaman index
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Task $task): bool
    {
        return $user->id === $task->user_id || $user->id === $task->assigned_to_user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true; // Semua user boleh membuat task
    }

    /**
     * Determine whether the user can update the model.
     * Sama dengan logic 'view'
     */
    public function update(User $user, Task $task): bool
    {
        return $user->id === $task->user_id || $user->id === $task->assigned_to_user_id;
    }

    /**
     * Determine whether the user can complete the model.
     * Sama dengan logic 'update'
     */
    public function complete(User $user, Task $task): bool
    {
        return $user->id === $task->user_id || $user->id === $task->assigned_to_user_id;
    }

    /**
     * Determine whether the user can delete the model.
     * Hanya pembuat asli yang bisa hapus
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    // ... sisa method (restore, forceDelete) bisa dibiarkan atau dihapus
}
