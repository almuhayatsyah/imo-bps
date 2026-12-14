<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    public $timestamps = false;

    protected $fillable = [
        'pengajuan_id',
        'tgl_pembayaran',
        'metode',
        'no_referensi',
        'nominal_dicairkan',
        'file',
        'keterangan',
        'created_at',
    ];

    protected $casts = [
        'tgl_pembayaran' => 'date',
        'nominal_dicairkan' => 'float',
        'created_at' => 'datetime',
    ];

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanHonor::class, 'pengajuan_id');
    }
}
