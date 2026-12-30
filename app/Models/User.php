<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /** Role admin eAdmisi lama — tetap diterima sebagai admin modul eAdmisi. */
    public const ROLE_ADMIN = 'admin';

    /** Admin Admisi: login berbasis role, punya akses 2 modul (eAdmisi & ePortal). */
    public const ROLE_ADMIN_ADMISI = 'admin-admisi';

    /** Administrator tenant (paket eCampuz NOVA Plus): showcase penuh, klik hanya modul yang sudah ada. */
    public const ROLE_ADMINISTRATOR = 'administrator';

    /** Admin SPMI: akses modul eSPMI (Penjaminan Mutu Internal). */
    public const ROLE_ADMIN_SPMI = 'admin-spmi';

    public const ROLE_CALON = 'calon-mahasiswa';

    /** Paket langganan tenant yang ditampilkan di showcase Administrator. */
    public const PACKAGE_NOVA_PLUS = 'eCampuz NOVA Plus';

    // ---------------------------------------------------------------------
    // Multi-role: satu user bisa memiliki beberapa role (`roles` JSON).
    // Role utama tetap di kolom `role`; role aktif dipilih lewat menu
    // "Ubah Peran" di dropdown profil dan disimpan di session. Semua cek
    // akses di aplikasi memakai role aktif (bukan seluruh role yang dimiliki),
    // kecuali daftar role yang ditawarkan di menu Ganti Peran.
    // ---------------------------------------------------------------------

    /** Seluruh role yang dimiliki user (kolom `roles`, fallback ke role utama). */
    public function allRoles(): array
    {
        $roles = is_array($this->roles) ? $this->roles : [];
        $roles = array_values(array_unique(array_filter($roles)));

        if ($roles === [] && $this->role) {
            $roles = [$this->role];
        }

        return $roles;
    }

    /**
     * Role yang sedang dipakai pada sesi ini. Bila session belum berisi
     * (atau berisi role yang tidak lagi dimiliki), fallback ke role utama.
     */
    public function activeRole(): string
    {
        $active = session('active_role');

        return is_string($active) && in_array($active, $this->allRoles(), true)
            ? $active
            : $this->role;
    }

    public function hasRole(string $role): bool
    {
        return in_array($role, $this->allRoles(), true);
    }

    /** Label tampilan untuk satu role (dipakai menu Ubah Peran & header). */
    public function roleLabelFor(?string $role = null): string
    {
        return match ($role ?? $this->activeRole()) {
            self::ROLE_ADMINISTRATOR => __('header.userRole'),
            self::ROLE_ADMIN_ADMISI => __('header.userRoleAdminAdmisi'),
            self::ROLE_ADMIN_SPMI => __('header.userRoleAdminSpmi'),
            self::ROLE_CALON => __('header.userRoleCalon'),
            default => __('header.userRole'),
        };
    }

    /** Modul yang dilekatkan ke satu role tertentu (tanpa tergantung role aktif). */
    public static function modulesForRole(string $role): array
    {
        return match ($role) {
            self::ROLE_ADMINISTRATOR => ['*'],
            self::ROLE_ADMIN_ADMISI => ['eadmisi', 'eportal', 'epembayaran'],
            self::ROLE_ADMIN_SPMI => ['espmi'],
            self::ROLE_ADMIN, self::ROLE_CALON => ['eadmisi'],
            default => [],
        };
    }

    /**
     * Modul/aplikasi yang boleh dibuka role aktif ini. Administrator membuka
     * katalog penuh (lihat AppsController::catalog()) tetapi baru modul
     * yang sudah ada yang bisa diklik; role lain modul tunggalnya.
     */
    public function modules(): array
    {
        return self::modulesForRole($this->activeRole());
    }

    public function hasModuleAccess(string $module): bool
    {
        $modules = $this->modules();

        return in_array('*', $modules, true) || in_array($module, $modules, true);
    }

    /** Apakah role tertentu (yang dimiliki/diuji) boleh membuka modul ini. */
    public function roleHasModuleAccess(string $role, string $module): bool
    {
        $modules = self::modulesForRole($role);

        return in_array('*', $modules, true) || in_array($module, $modules, true);
    }

    /**
     * Gabungan modul dari seluruh role yang dimiliki user.
     * Dipakai app switcher agar user multi-role bisa berpindah modul
     * walau role aktifnya saat ini hanya mengakses satu modul.
     */
    public function allModules(): array
    {
        if ($this->isAdministrator() || $this->hasRole(self::ROLE_ADMINISTRATOR)) {
            return ['*'];
        }

        $modules = [];
        foreach ($this->allRoles() as $role) {
            $modules = array_merge($modules, self::modulesForRole($role));
        }

        return array_values(array_unique($modules));
    }

    public function isAdministrator(): bool
    {
        return $this->activeRole() === self::ROLE_ADMINISTRATOR;
    }

    /**
     * Jumlah modul aktif untuk pill "Modul aktif" di showcase (sesuai role aktif).
     * Dihitung dari katalog yang benar-benar bisa dibuka role ini
     * (`implemented` + akses role) — bukan dari daftar modul historis,
     * agar modul disabled seperti ePortal tidak ikut terhitung.
     */
    public function moduleCountForShowcase(): int
    {
        if ($this->isAdministrator()) {
            return count(app(\App\Http\Controllers\AppsController::class)->catalog());
        }

        return collect(app(\App\Http\Controllers\AppsController::class)->catalog())
            ->filter(fn (array $module) => $module['implemented'] && $this->hasModuleAccess($module['key']))
            ->count();
    }

    /** Admin modul eAdmisi pada role aktif (`admin`, `admin-admisi`, `administrator`). */
    public function isEadmisiAdmin(): bool
    {
        return in_array($this->activeRole(), [self::ROLE_ADMIN, self::ROLE_ADMIN_ADMISI, self::ROLE_ADMINISTRATOR], true);
    }

    /** Admin modul eSPMI pada role aktif (`admin-spmi` atau `administrator`). */
    public function isEspmiAdmin(): bool
    {
        return in_array($this->activeRole(), [self::ROLE_ADMIN_SPMI, self::ROLE_ADMINISTRATOR], true);
    }

    /**
     * Path beranda setelah login / setelah ganti peran (berdasarkan role aktif):
     * multi-modul -> pemilih modul, calon -> dashboard calon,
     * admin-spmi -> dashboard eSPMI, admin lain -> dashboard eAdmisi.
     */
    public function homePath(): string
    {
        return match (true) {
            $this->activeRole() === self::ROLE_CALON => '/calon/dashboard',
            $this->isAdministrator() => '/apps',
            $this->activeRole() === self::ROLE_ADMIN_SPMI => '/espmi/dashboard',
            count($this->modules()) > 1 => '/apps',
            default => '/eadmisi/dashboard',
        };
    }

    /** Label tampilan role aktif untuk header/pill (mis. "Admin Admisi"). */
    public function roleLabel(): string
    {
        return $this->roleLabelFor();
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'app',
        'role',
        'roles',
    ];

    public function biodata(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Biodata::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'roles' => 'array',
        ];
    }
}
