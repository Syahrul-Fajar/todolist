<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate; // Pastikan ini ada
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate; // Tambahkan jika belum ada
use App\Models\User; // Tambahkan ini

class AuthServiceProvider extends ServiceProvider
{
   // ... properti $policies

   public function boot(): void
   {
      $this->registerPolicies();

      // Definisikan Gate untuk Admin
      // Gate ini akan memeriksa apakah user memiliki hak untuk melihat semua tugas
      Gate::define('view-all-tasks', function (User $user) {
         return $user->is_admin;
      });
   }
}
