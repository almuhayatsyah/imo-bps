<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PengajuanHonor extends Model
{
    protected $table = 'pengajuan_honor';

    public const TAHAP_LABELS = [
        1 => 'Cek Staf Keuangan',
        2 => 'Persetujuan PPK',
        3 => 'Penerbitan SPM (PPSPM)',
        4 => 'Pencairan Bendahara',
    ];

    protected $fillable = [
        'kode_pengajuan',
        'nip',
        'tim_id',
        'antrian',
        'tahap',
        'nama_kegiatan',
        'tgl_pelaksanaan',
        'tgl_ditahan',
        'nominal',
        'status',
        'is_pending',
        'pemilik_aksi',
        'revisi_ke',
        'catatan_revisi',
        'status_id',
        'id_pembayaran',
        'pjk',
        'anggaran_id',
        'updated_by',
    ];

    protected $casts = [
        'nominal' => 'float',
        'antrian' => 'integer',
        'tahap' => 'integer',
        'is_pending' => 'boolean',
        'revisi_ke' => 'integer',
        'tgl_pelaksanaan' => 'date',
        'tgl_ditahan' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nip', 'nip');
    }

    public function tim(): BelongsTo
    {
        return $this->belongsTo(TimKerja::class, 'tim_id');
    }

    public function statusRef(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status_id', 'id_status');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailAnggaran::class, 'id_pengajuanhonor');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'pengajuan_id');
    }

    public function spj(): HasOne
    {
        return $this->hasOne(Spj::class, 'pengajuan_id');
    }

    public function getTahapLabelAttribute(): string
    {
        return self::TAHAP_LABELS[$this->tahap] ?? 'Proses Verifikasi';
    }
}
