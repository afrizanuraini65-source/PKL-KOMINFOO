<?php

namespace App\Models;

use App\Models\Concerns\HasTanggal;
use Database\Factories\LogbookFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Logbook extends Model
{
    /** @use HasFactory<LogbookFactory> */
    use HasFactory, HasTanggal;

    /**
     * user_id sengaja tidak fillable agar tidak dapat dimanipulasi dari request.
     */
    protected $fillable = [
        'tanggal',
        'bidang_id',
        'judul_kegiatan',
        'deskripsi_kegiatan',
        'status',
    ];

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
