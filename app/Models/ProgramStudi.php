<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    public const JENJANGS = ['D3', 'S1', 'S2', 'S3'];

    /** Jumlah data per batch pada infinite scroll tabel Program Studi. */
    public const PER_PAGE = 10;

    protected $fillable = [
        'kode',
        'nama',
        'jenjang',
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
            'nama' => $this->nama,
            'jenjang' => $this->jenjang,
            'fakultas' => $this->fakultas,
            'is_active' => (bool) $this->is_active,
            'status_label' => $this->statusLabel(),
        ];
    }
}
