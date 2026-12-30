<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Halaman pemilih modul setelah login (Dashboard App Showcase).
 * Role multi-modul (admin-admisi, administrator) diarahkan ke sini;
 * Administrator melihat katalog penuh paket dengan info paket tenant.
 */
class AppsController extends Controller
{
    /**
     * Katalog modul paket (19 modul seperti desain NOVA Plus).
     * 'implemented' = modul sudah ada di project dan kartunya bisa diklik.
     * 'logo' = ikon app modul (default logo-app.png; mCampuz punya logo sendiri).
     */
    public function catalog(): array
    {
        $module = fn (string $key, string $nameKey, string $taglineKey, ?string $path = null, ?string $logo = null) => [
            'key' => $key,
            'name' => __($nameKey),
            'tagline' => __($taglineKey),
            'path' => $path,
            'implemented' => $path !== null,
            'logo' => $logo ?? '/assets/images/logo/logo-app.png',
        ];

        return [
            $module('eadmisi', 'apps.eadmisi.name', 'apps.eadmisi.tagline', '/eadmisi/dashboard'),
            $module('eregistrasi', 'apps.eregistrasi.name', 'apps.eregistrasi.tagline'),
            $module('epembayaran', 'apps.epembayaran.name', 'apps.epembayaran.tagline', '/epembayaran/dashboard'),
            $module('eakademik', 'apps.eakademik.name', 'apps.eakademik.tagline'),
            // ePortal sengaja disabled: modulnya belum ada (masih dummy),
            // sama seperti modul katalog lain yang belum diimplementasikan.
            $module('eportal', 'apps.eportal.name', 'apps.eportal.tagline'),
            $module('epustaka', 'apps.epustaka.name', 'apps.epustaka.tagline'),
            $module('edigilib', 'apps.edigilib.name', 'apps.edigilib.tagline'),
            $module('eriset', 'apps.eriset.name', 'apps.eriset.tagline'),
            $module('eriset-portal', 'apps.erisetPortal.name', 'apps.erisetPortal.tagline'),
            $module('esdm', 'apps.esdm.name', 'apps.esdm.tagline'),
            $module('easet', 'apps.easet.name', 'apps.easet.tagline'),
            $module('edashboard', 'apps.edashboard.name', 'apps.edashboard.tagline'),
            $module('ealumni', 'apps.ealumni.name', 'apps.ealumni.tagline'),
            $module('portal-alumni', 'apps.portalAlumni.name', 'apps.portalAlumni.tagline'),
            $module('efinansi', 'apps.efinansi.name', 'apps.efinansi.tagline'),
            $module('online-test', 'apps.onlineTest.name', 'apps.onlineTest.tagline'),
            $module('online-test-portal', 'apps.onlineTestPortal.name', 'apps.onlineTestPortal.tagline'),
            $module('espmi', 'apps.espmi.name', 'apps.espmi.tagline', '/espmi/dashboard'),
            $module('mcampuz', 'apps.mcampuz.name', 'apps.mcampuz.tagline', null, '/assets/images/logo/logo-mcampuz.png'),
        ];
    }

    /** Modul yang dilewatkan ke app switcher sidebar (hanya yang bisa diklik). */
    public function modules(): array
    {
        return collect($this->catalog())
            ->where('implemented', true)
            ->values()
            ->all();
    }

    public function index(): View
    {
        $user = Auth::user();
        // Showcase terbuka untuk user multi-role (role aktif tunggal seperti
        // admin-spmi tetap boleh membuka, isinya mengikuti role aktif).
        abort_unless($user && ($user->isAdministrator() || count($user->allRoles()) > 1), 403);

        $modules = $user->isAdministrator()
            ? $this->catalog()
            : collect($this->catalog())
                ->filter(fn (array $module) => $module['implemented'] && $user->hasModuleAccess($module['key']))
                ->values()
                ->all();

        return view('pages.apps.index', [
            'title' => __('apps.title'),
            'user' => $user,
            'modules' => $modules,
            'isAdministrator' => $user->isAdministrator(),
        ]);
    }
}
