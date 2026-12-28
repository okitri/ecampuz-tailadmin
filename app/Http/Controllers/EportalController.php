<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Dashboard modul ePortal — hanya role dengan akses modul eportal
 * (saat ini admin-admisi).
 */
class EportalController extends Controller
{
    public function dashboard(): View
    {
        abort_unless(Auth::user()?->hasModuleAccess('eportal'), 403);

        return view('pages.eportal.dashboard', ['title' => __('eportal.title')]);
    }
}
