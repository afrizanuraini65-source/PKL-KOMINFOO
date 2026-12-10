<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function edit(): View
    {
        return view('admin.pengaturan', [
            'jamMasuk' => Setting::jamMasuk(),
            'jamPulang' => Setting::jamPulang(),
            'toleransi' => Setting::toleransiTerlambat(),
            'hariKerja' => Setting::hariKerja(),
            'namaHari' => Setting::NAMA_HARI,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jam_masuk' => ['required', 'date_format:H:i'],
            'jam_pulang' => ['required', 'date_format:H:i', 'after:jam_masuk'],
            'toleransi_terlambat' => ['required', 'integer', 'between:0,180'],
            'hari_kerja' => ['required', 'array', 'min:1'],
            'hari_kerja.*' => ['integer', 'between:1,7'],
        ]);

        Setting::simpan([
            'jam_masuk' => $data['jam_masuk'],
            'jam_pulang' => $data['jam_pulang'],
            'toleransi_terlambat' => $data['toleransi_terlambat'],
            'hari_kerja' => collect($data['hari_kerja'])->map(fn ($hari) => (int) $hari)->unique()->sort()->implode(','),
        ]);

        return back()->with('success', 'Pengaturan jam kerja berhasil disimpan.');
    }
}
