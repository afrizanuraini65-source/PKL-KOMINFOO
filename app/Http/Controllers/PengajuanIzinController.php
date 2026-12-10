<?php

namespace App\Http\Controllers;

use App\JenisIzin;
use App\Models\PengajuanIzin;
use App\StatusPengajuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengajuanIzinController extends Controller
{
    public function create(): View
    {
        return view('presensi.izin-create', [
            'jenisIzin' => JenisIzin::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'tanggal' => ['required', 'date', 'after_or_equal:'.today()->subDays(7)->toDateString(), 'before_or_equal:'.today()->addDays(60)->toDateString()],
            'jenis' => ['required', Rule::enum(JenisIzin::class)],
            'alasan' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $sudahHadir = $user->presences()
            ->whereDate('tanggal', $data['tanggal'])
            ->whereNotNull('jam_masuk')
            ->exists();

        if ($sudahHadir) {
            return back()->withInput()->withErrors(['tanggal' => 'Anda sudah melakukan check-in pada tanggal tersebut.']);
        }

        $sudahDiajukan = $user->pengajuanIzins()
            ->whereDate('tanggal', $data['tanggal'])
            ->whereIn('status', [StatusPengajuan::Menunggu, StatusPengajuan::Disetujui])
            ->exists();

        if ($sudahDiajukan) {
            return back()->withInput()->withErrors(['tanggal' => 'Sudah ada pengajuan izin/sakit untuk tanggal tersebut.']);
        }

        $user->pengajuanIzins()->create($data);

        return redirect()->route('presensi.index')
            ->with('success', 'Pengajuan '.strtolower($data['jenis']).' berhasil dikirim dan menunggu persetujuan admin.');
    }

    /**
     * Peserta dapat membatalkan pengajuan miliknya yang masih menunggu.
     */
    public function destroy(Request $request, PengajuanIzin $pengajuanIzin): RedirectResponse
    {
        abort_unless($pengajuanIzin->user_id === $request->user()->id, 403);

        if (! $pengajuanIzin->isMenunggu()) {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak dapat dibatalkan.');
        }

        $pengajuanIzin->delete();

        return back()->with('success', 'Pengajuan berhasil dibatalkan.');
    }
}
