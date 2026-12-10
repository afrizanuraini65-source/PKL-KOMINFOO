<?php

namespace App;

enum StatusPengajuan: string
{
    case Menunggu = 'Menunggu';
    case Disetujui = 'Disetujui';
    case Ditolak = 'Ditolak';

    public function badgeClass(): string
    {
        return match ($this) {
            self::Menunggu => 'badge-soft-warning',
            self::Disetujui => 'badge-soft-success',
            self::Ditolak => 'badge-soft-danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Menunggu => 'bi-hourglass-split',
            self::Disetujui => 'bi-check-circle',
            self::Ditolak => 'bi-x-circle',
        };
    }
}
