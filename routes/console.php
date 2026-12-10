<?php

use App\Models\Presence;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('presensi:tandai-tanpa-keterangan {--tanggal= : Tanggal (Y-m-d), default hari ini}', function () {
    $tanggal = $this->option('tanggal') ? Carbon::parse($this->option('tanggal')) : today();

    $jumlah = Presence::tandaiTanpaKeterangan($tanggal);

    $this->info("{$jumlah} peserta ditandai Tanpa Keterangan pada {$tanggal->toDateString()}.");
})->purpose('Menandai peserta yang tidak presensi pada hari kerja sebagai Tanpa Keterangan');

Schedule::command('presensi:tandai-tanpa-keterangan')->dailyAt('23:55')->withoutOverlapping();
