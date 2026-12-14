<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $primaryKey = 'nip';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'nip',
        'nama',
        'username',
        'email',
        'sso_id',
        'password',
        'id_role',
        'id_jabatan',
        'tim_id',
    ];

    protected $hidden = [
        'password',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan');
    }

    public function tim(): BelongsTo
    {
        return $this->belongsTo(TimKerja::class, 'tim_id');
    }

    public function pengajuans(): HasMany
    {
        return $this->hasMany(PengajuanHonor::class, 'nip', 'nip');
    }
}
