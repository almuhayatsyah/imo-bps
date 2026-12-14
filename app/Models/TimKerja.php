<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimKerja extends Model
{
    protected $table = 'tim_kerja';

    protected $fillable = [
        'kode_tim',
        'nama_tim',
        'ketua_nip',
    ];

    public function ketua(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'ketua_nip', 'nip');
    }

    public function anggarans(): HasMany
    {
        return $this->hasMany(Anggaran::class, 'tim_id');
    }

    public function pegawais(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'tim_id');
    }

    public function pengajuans(): HasMany
    {
        return $this->hasMany(PengajuanHonor::class, 'tim_id');
    }
}
