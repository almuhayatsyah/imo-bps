<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Spj extends Model
{
    protected $table = 'spj';

    protected $fillable = [
        'pengajuan_id',
        'realisasi_riil',
        'sisa_kembalian',
        'file_kuitansi',
        'file_daftar_hadir',
        'file_foto',
        'file_bukti_transfer_sisa',
        'status_spj',
        'catatan',
        'verified_at',
    ];

    protected $casts = [
        'realisasi_riil' => 'float',
        'sisa_kembalian' => 'float',
        'verified_at' => 'datetime',
    ];

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanHonor::class, 'pengajuan_id');
    }
}
