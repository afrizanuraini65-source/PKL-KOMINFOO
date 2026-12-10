<?php

namespace App;

enum JenisIzin: string
{
    case Izin = 'Izin';
    case Sakit = 'Sakit';

    public function statusPresensi(): StatusPresensi
    {
        return match ($this) {
            self::Izin => StatusPresensi::Izin,
            self::Sakit => StatusPresensi::Sakit,
        };
    }
}
