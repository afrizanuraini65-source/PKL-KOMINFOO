<?php

namespace App\Models;

use App\JenisIzin;
use App\Models\Concerns\HasTanggal;
use App\StatusPengajuan;
use Database\Factories\PengajuanIzinFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanIzin extends Model
{
    /** @use HasFactory<PengajuanIzinFactory> */
    use HasFactory, HasTanggal;

    protected $fillable = [
        'tanggal',
        'jenis',
        'alasan',
        'keterangan',
    ];

    protected $attributes = [
        'status' => 'Menunggu',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisIzin::class,
            'status' => StatusPengajuan::class,
            'ditinjau_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function peninjau(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditinjau_oleh');
    }

    public function isMenunggu(): bool
    {
        return $this->status === StatusPengajuan::Menunggu;
    }
}
