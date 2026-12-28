<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Dashboard modul eSPMI — hanya role dengan akses modul espmi
 * (saat ini administrator).
 */
class EspmiController extends Controller
{
    public function dashboard(): View
    {
        abort_unless(Auth::user()?->hasModuleAccess('espmi'), 403);

        return view('pages.espmi.dashboard', ['title' => __('espmi.title')]);
    }
}
