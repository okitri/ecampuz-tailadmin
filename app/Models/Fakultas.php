<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Fakultas pada modul ePembayaran (menu Akademik -> Fakultas).
 *
 * Data bersifat read-only di ePembayaran: rekaman ini adalah hasil
 * tarikan dari eAdmisi, sehingga tidak ada form tambah/ubah/hapus
 * untuk model ini — perubahan data dilakukan di eAdmisi.
 */
class Fakultas extends Model
{
    /** Jumlah data per batch pada infinite scroll tabel Fakultas. */
    public const PER_PAGE = 10;

    protected $table = 'fakultas';

    protected $fillable = [
        'kode',
        'nama',
    ];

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
        ];
    }
}
