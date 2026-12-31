<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Tarif per Angkatan ePembayaran (Pengaturan -> Tarif & Potongan ->
 * Tarif per Angkatan): tarif yang berlaku per angkatan, jenis
 * pembayaran, gelombang, program studi, dan jalur masuk. Dikelola
 * langsung di ePembayaran (tambah/ubah), berbeda dengan menu
 * Akademik yang read-only.
 */
class TarifPerAngkatan extends Model
{
    /** Pilihan waktu kuliah pada form tarif. */
    public const WAKTU_KULIAH = ['Pagi', 'Sore', 'Malam'];

    /** Jumlah data per batch pada infinite scroll tabel Tarif per Angkatan. */
    public const PER_PAGE = 10;

    protected $table = 'tarif_per_angkatan';

    protected $fillable = [
        'angkatan',
        'jenis_pembayaran',
        'gelombang',
        'program_studi',
        'jalur_masuk',
        'pembayaran_awal',
        'pembayaran_akhir',
        'waktu_kuliah',
        'tarif',
        'skema_cicilan',
    ];

    protected function casts(): array
    {
        return [
            'pembayaran_awal' => 'date',
            'pembayaran_akhir' => 'date',
            'tarif' => 'integer',
            'skema_cicilan' => 'boolean',
        ];
    }

    public function skemaLabel(): string
    {
        return $this->skema_cicilan ? 'Ya' : 'Tidak';
    }

    /** Nominal tarif terformat Rupiah, mis. "Rp. 1.000.000". */
    public function tarifFormatted(): string
    {
        return 'Rp. '.number_format($this->tarif, 0, ',', '.');
    }

    /**
     * Representasi baris tabel untuk respons JSON infinite scroll.
     * Tanggal & tarif sudah dalam format tampil (16 Dec 2026 / Rp. 1.000.000).
     */
    public function toRow(int $no): array
    {
        return [
            'id' => $this->id,
            'no' => $no,
            'angkatan' => $this->angkatan,
            'jenis_pembayaran' => $this->jenis_pembayaran,
            'gelombang' => $this->gelombang,
            'program_studi' => $this->program_studi,
            'jalur_masuk' => $this->jalur_masuk,
            'pembayaran_awal' => $this->pembayaran_awal?->format('d M Y'),
            'pembayaran_akhir' => $this->pembayaran_akhir?->format('d M Y'),
            'waktu_kuliah' => $this->waktu_kuliah,
            'tarif' => $this->tarifFormatted(),
            'skema_cicilan' => (bool) $this->skema_cicilan,
            'skema_label' => $this->skemaLabel(),
        ];
    }
}
