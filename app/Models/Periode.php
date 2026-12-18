<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Periode extends Model
{
    public const SEMESTERS = ['Ganjil', 'Genap'];

    /** Jumlah data per batch pada infinite scroll tabel Periode. */
    public const PER_PAGE = 10;

    protected $fillable = [
        'tahun_akademik',
        'semester',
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

    /**
     * Jadikan periode ini satu-satunya yang aktif (periode aktif lain dinonaktifkan).
     */
    public function activate(): bool
    {
        return DB::transaction(function () {
            static::query()
                ->whereKeyNot($this->getKey())
                ->where('is_active', true)
                ->update(['is_active' => false]);

            return $this->forceFill(['is_active' => true])->save();
        });
    }

    /**
     * Nonaktifkan semua periode lain bila periode ini disimpan sebagai aktif.
     */
    public function deactivateOthers(): void
    {
        static::query()
            ->whereKeyNot($this->getKey())
            ->where('is_active', true)
            ->update(['is_active' => false]);
    }

    public function statusLabel(): string
    {
        return $this->is_active
            ? __('periode.status.active')
            : __('periode.status.inactive');
    }

    public function fullLabel(): string
    {
        return "{$this->tahun_akademik} — {$this->semester}";
    }

    /**
     * Representasi baris tabel untuk respons JSON infinite scroll.
     */
    public function toRow(int $no): array
    {
        return [
            'id' => $this->id,
            'no' => $no,
            'tahun_akademik' => $this->tahun_akademik,
            'semester' => $this->semester,
            'is_active' => (bool) $this->is_active,
            'status_label' => $this->statusLabel(),
        ];
    }
}
