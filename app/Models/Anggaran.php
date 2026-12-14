<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggaran extends Model
{
    protected $table = 'anggaran';

    public $timestamps = false;

    protected $fillable = [
        'tim_id',
        'kode_program',
        'kode_kegiatan',
        'kode_KRO',
        'kode_RO',
        'kode_komponen',
        'kode_subkomponen',
        'kode_belanja',
        'program',
        'kegiatan',
        'kro',
        'ro',
        'komponen',
        'sub_komponen',
        'belanja',
        'detail_belanja',
        'volume',
        'satuan',
        'harga_satuan',
        'nominal_anggaran',
        'terpakai',
        'realisasi_anggaran',
        'is_blocked',
    ];

    protected $casts = [
        'volume' => 'integer',
        'harga_satuan' => 'float',
        'nominal_anggaran' => 'float',
        'terpakai' => 'float',
        'realisasi_anggaran' => 'float',
        'is_blocked' => 'boolean',
    ];

    public function tim(): BelongsTo
    {
        return $this->belongsTo(TimKerja::class, 'tim_id');
    }

    public function detailPengajuans(): HasMany
    {
        return $this->hasMany(DetailAnggaran::class, 'anggaran_id');
    }

    public function getKodeMakAttribute(): string
    {
        $parts = array_filter([
            $this->kode_RO ?: $this->kode_kegiatan,
            $this->kode_komponen,
            $this->kode_subkomponen,
            $this->kode_belanja,
        ], fn ($v) => $v !== null && $v !== '');

        return implode('.', $parts);
    }

    public function getSisaAttribute(): float
    {
        $used = max((float) $this->terpakai, (float) $this->realisasi_anggaran);
        return max(0.0, (float) $this->nominal_anggaran - $used);
    }

    public function getVolumeTersediaAttribute(): int
    {
        if ((float) $this->harga_satuan <= 0) {
            return (int) $this->volume;
        }
        return max(0, (int) floor($this->sisa / (float) $this->harga_satuan));
    }
}
