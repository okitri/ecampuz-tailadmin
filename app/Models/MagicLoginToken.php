<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class MagicLoginToken extends Model
{
    /** Masa berlaku tautan magic link (menit). */
    public const EXPIRES_MINUTES = 15;

    protected $fillable = [
        'user_id',
        'token_hash',
        'expires_at',
        'used_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Buat token baru untuk user: token lama yang belum dipakai dinonaktifkan,
     * lalu kembalikan token mentah (hanya hash-nya yang disimpan).
     */
    public static function issueFor(User $user): string
    {
        static::query()
            ->where('user_id', $user->id)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $plain = Str::random(64);

        static::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $plain),
            'expires_at' => now()->addMinutes(self::EXPIRES_MINUTES),
        ]);

        return $plain;
    }

    public function isUsable(): bool
    {
        return $this->used_at === null && $this->expires_at->isFuture();
    }

    /** Tandai terpakai (sekali pakai). */
    public function consume(): bool
    {
        if (! $this->isUsable()) {
            return false;
        }

        $this->used_at = Carbon::now();

        return $this->save();
    }
}
