<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailAnggaran extends Model
{
    protected $table = 'detail_anggaran';

    public $timestamps = false;

    protected $fillable = [
        'anggaran_id',
        'id_pengajuanhonor',
        'volume_diajukan',
        'harga_satuan',
        'subtotal',
    ];

    protected $casts = [
        'volume_diajukan' => 'integer',
        'harga_satuan' => 'float',
        'subtotal' => 'float',
    ];

    public function anggaran(): BelongsTo
    {
        return $this->belongsTo(Anggaran::class, 'anggaran_id');
    }

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanHonor::class, 'id_pengajuanhonor');
    }
}
