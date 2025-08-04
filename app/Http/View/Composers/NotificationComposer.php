<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;

class NotificationComposer
{
   /**
    * Bind data to the view.
    */
   public function compose(View $view)
   {
      // PERBAIKAN: Pertama, periksa apakah user sudah login. Ini lebih aman.
      if (auth()->check()) {
         // Jika sudah login, ambil notifikasi yang belum dibaca.
         $view->with('unreadNotifications', auth()->user()->unreadNotifications);
      } else {
         // Jika belum login (misalnya di halaman login/register),
         // kirim sebuah "koleksi kosong" agar tidak terjadi error di view.
         $view->with('unreadNotifications', collect());
      }
   }
}
