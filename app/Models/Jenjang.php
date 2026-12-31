<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Jenjang pada modul ePembayaran (menu Akademik -> Jenjang).
 *
 * Data bersifat read-only di ePembayaran: rekaman ini adalah hasil
 * tarikan dari eAdmisi, sehingga tidak ada form tambah/ubah/hapus
 * untuk model ini — perubahan data dilakukan di eAdmisi.
 */
class Jenjang extends Model
{
    /** Jumlah data per batch pada infinite scroll tabel Jenjang. */
    public const PER_PAGE = 10;

    protected $table = 'jenjang';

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
