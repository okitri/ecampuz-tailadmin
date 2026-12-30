<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Dashboard modul ePembayaran — hanya role dengan akses modul epembayaran
 * (saat ini administrator & admin-admisi).
 */
class EpembayaranController extends Controller
{
    public function dashboard(): View
    {
        abort_unless(Auth::user()?->hasModuleAccess('epembayaran'), 403);

        return view('pages.epembayaran.dashboard', ['title' => __('epembayaran.title')]);
    }
}
