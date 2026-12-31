<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Program Studi pada modul ePembayaran (menu Akademik -> Program Studi).
 *
 * Bukan model Program Studi eAdmisi (CRUD): rekaman ini adalah hasil
 * tarikan dari eAdmisi untuk kebutuhan pembayaran, sehingga tidak ada
 * form tambah/ubah/hapus untuk model ini — perubahan data dilakukan
 * di eAdmisi.
 */
class EpembayaranProgramStudi extends Model
{
    /** Jumlah data per batch pada infinite scroll tabel Program Studi. */
    public const PER_PAGE = 10;

    protected $table = 'epembayaran_program_studis';

    protected $fillable = [
        'kode',
        'nama',
        'fakultas',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('is_active', false);
    }

    public function statusLabel(): string
    {
        return $this->is_active
            ? __('epembayaranProgramStudi.status.active')
            : __('epembayaranProgramStudi.status.inactive');
    }

    /**
     * Representasi baris tabel untuk respons JSON infinite scroll.
     */
    public function toRow(int $no): array
    {
        return [
            'id' => $this->id,
            'no' => $no,
            'kode' => $this->kode,
            'nama' => $this->nama,
            'fakultas' => $this->fakultas,
            'is_active' => (bool) $this->is_active,
            'status_label' => $this->statusLabel(),
        ];
    }
}
