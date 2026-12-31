<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Mahasiswa pada modul ePembayaran (menu Akademik -> Mahasiswa).
 *
 * Data bersifat read-only di ePembayaran: rekaman ini adalah hasil
 * tarikan dari eAdmisi, sehingga tidak ada form tambah/ubah/hapus
 * untuk model ini — perubahan data dilakukan di eAdmisi.
 */
class Mahasiswa extends Model
{
    /** Status mahasiswa dari eAdmisi: sudah aktif atau masih calon. */
    public const STATUSES = ['aktif', 'calon'];

    /** Jumlah data per batch pada infinite scroll tabel Mahasiswa. */
    public const PER_PAGE = 10;

    protected $table = 'mahasiswas';

    protected $fillable = [
        'nim',
        'no_tes',
        'no_pendaftaran',
        'nama',
        'status',
        'periode',
        'program_studi',
        'jenjang',
        'fakultas',
        'gelombang',
        'jalur',
        'waktu_kuliah',
        'ukt',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    public function scopeCalon(Builder $query): Builder
    {
        return $query->where('status', 'calon');
    }

    public function statusLabel(): string
    {
        return $this->status === 'aktif'
            ? __('epembayaranMahasiswa.status.active')
            : __('epembayaranMahasiswa.status.calon');
    }

    /**
     * Representasi baris tabel untuk respons JSON infinite scroll.
     */
    public function toRow(int $no): array
    {
        return [
            'id' => $this->id,
            'no' => $no,
            'nim' => $this->nim,
            'no_tes' => $this->no_tes,
            'no_pendaftaran' => $this->no_pendaftaran,
            'nama' => $this->nama,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'periode' => $this->periode,
            'program_studi' => $this->program_studi,
            'jenjang' => $this->jenjang,
            'fakultas' => $this->fakultas,
            'gelombang' => $this->gelombang,
            'jalur' => $this->jalur,
            'waktu_kuliah' => $this->waktu_kuliah,
            'ukt' => $this->ukt,
        ];
    }
}
