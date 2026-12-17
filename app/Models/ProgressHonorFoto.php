<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressHonorFoto extends Model
{
    protected $table = 'progress_honor_foto';

    protected $fillable = [
        'progress_honor_id', 'nama_file', 'file_path', 'mime_type', 'ukuran',
        'latitude', 'longitude', 'gps_accuracy', 'captured_at', 'capture_source',
        'desa', 'kecamatan', 'kabupaten', 'provinsi', 'altitude', 'speed_kmh',
    ];

    protected function casts(): array
    {
        return ['captured_at' => 'datetime'];
    }

    public function progressHonor(): BelongsTo
    {
        return $this->belongsTo(ProgressHonor::class, 'progress_honor_id');
    }
}