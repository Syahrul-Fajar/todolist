<?php

namespace App\Notifications;

use App\Models\Task; // <-- Tambahkan ini
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssigned extends Notification
{
    use Queueable;

    // Tambahkan properti untuk menyimpan data tugas
    protected $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function via(object $notifiable): array
    {
        // Kita hanya akan mengirim notifikasi ke database untuk saat ini
        return ['database'];
    }

    // Method ini mendefinisikan data yang akan disimpan di database
    public function toDatabase(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'assigned_by_user_id' => auth()->id(),
            'assigned_by_user_name' => auth()->user()->name,
        ];
    }
}
