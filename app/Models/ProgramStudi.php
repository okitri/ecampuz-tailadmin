<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    public const JENJANGS = ['D3', 'S1', 'S2', 'S3'];

    /** Pilihan field Program pada form (sesuaikan dengan program kampus bila berubah). */
    public const PROGRAMS = ['Reguler', 'Kelas Karyawan', 'Internasional'];

    /** Kelompok prodi untuk pengelompokan tes/CBT: Eksakta atau Non Eksakta. */
    public const KELOMPOKS = ['Eksakta', 'Non Eksakta'];

    /** Jumlah data per batch pada infinite scroll tabel Program Studi. */
    public const PER_PAGE = 10;

    protected $fillable = [
        'kode',
        'label_nim',
        'label_no_pendaftaran',
        'nama',
        'jurusan',
        'jenjang',
        'program',
        'kelompok',
        'passing_grade',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'passing_grade' => 'integer',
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
            ? __('programStudi.status.active')
            : __('programStudi.status.inactive');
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
            'label_nim' => $this->label_nim,
            'label_no_pendaftaran' => $this->label_no_pendaftaran,
            'nama' => $this->nama,
            'jurusan' => $this->jurusan,
            'jenjang' => $this->jenjang,
            'program' => $this->program,
            'kelompok' => $this->kelompok,
            'passing_grade' => $this->passing_grade,
            'is_active' => (bool) $this->is_active,
            'status_label' => $this->statusLabel(),
        ];
    }
}
