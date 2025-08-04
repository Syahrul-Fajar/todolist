<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class SidebarComposer
{
   public function compose(View $view)
   {
      if (Auth::check()) {
         $projects = Auth::user()->projects()->get();
         $view->with('userProjects', $projects);
      } else {
         $view->with('userProjects', collect());
      }
   }
}
