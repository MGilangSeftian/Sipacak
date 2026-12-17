<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdministrasiBast extends Model
{
    protected $table = 'administrasi_bast';

    protected $fillable = [
        'kegiatan_id', 'sub_kegiatan_id', 'nama_ppk', 'nip_ppk', 'jabatan_ppk',
        'unit_kerja', 'alamat_unit_kerja', 'file_excel_path', 'file_excel_original_name', 'uploaded_at',
    ];

    protected function casts(): array
    {
        return ['uploaded_at' => 'datetime'];
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function subKegiatan(): BelongsTo
    {
        return $this->belongsTo(SubKegiatan::class, 'sub_kegiatan_id');
    }

    public function rows(): HasMany
    {
        return $this->hasMany(Bast::class, 'administrasi_bast_id');
    }
}