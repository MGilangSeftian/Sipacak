<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgressHonor extends Model
{
    protected $table = 'progress_honor';

    protected $fillable = ['penugasan_id', 'tanggal', 'laporan', 'jumlah', 'harga_satuan', 'nominal'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah' => 'integer',
            'harga_satuan' => 'decimal:2',
            'nominal' => 'decimal:2',
        ];
    }

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(Penugasan::class);
    }

    public function foto(): HasMany
    {
        return $this->hasMany(ProgressHonorFoto::class, 'progress_honor_id');
    }
}