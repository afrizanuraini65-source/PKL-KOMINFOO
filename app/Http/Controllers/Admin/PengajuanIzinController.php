<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanIzin;
use App\StatusPengajuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengajuanIzinController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'status' => ['nullable', Rule::enum(StatusPengajuan::class)],
        ]);
        $status = $filter['status'] ?? null;

        $pengajuan = PengajuanIzin::with(['user', 'peninjau'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [StatusPengajuan::Menunggu->value])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.izin.index', [
            'pengajuan' => $pengajuan,
            'status' => $status,
            'jumlahMenunggu' => PengajuanIzin::where('status', StatusPengajuan::Menunggu)->count(),
        ]);
    }

    /**
     * Menyetujui pengajuan dan mencatatnya sebagai presensi Izin/Sakit pada tanggal tersebut.
     */
    public function setujui(Request $request, PengajuanIzin $pengajuanIzin): RedirectResponse
    {
        $data = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        if (! $pengajuanIzin->isMenunggu()) {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $presensi = $pengajuanIzin->user->presences()->whereDate('tanggal', $pengajuanIzin->tanggal)->first();

        if ($presensi?->jam_masuk !== null) {
            return back()->with('error', 'Peserta sudah check-in pada tanggal tersebut, pengajuan tidak dapat disetujui.');
        }

        DB::transaction(function () use ($request, $pengajuanIzin, $presensi, $data) {
            $nilaiPresensi = [
                'status' => $pengajuanIzin->jenis->statusPresensi(),
                'keterangan' => $pengajuanIzin->alasan,
            ];

            if ($presensi) {
                $presensi->update($nilaiPresensi);
            } else {
                $pengajuanIzin->user->presences()->create(['tanggal' => $pengajuanIzin->tanggal->toDateString()] + $nilaiPresensi);
            }

            $this->tinjau($request, $pengajuanIzin, StatusPengajuan::Disetujui, $data['catatan_admin'] ?? null);
        });

        return back()->with('success', 'Pengajuan '.$pengajuanIzin->user->name.' disetujui dan tercatat di presensi.');
    }

    public function tolak(Request $request, PengajuanIzin $pengajuanIzin): RedirectResponse
    {
        $data = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        if (! $pengajuanIzin->isMenunggu()) {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $this->tinjau($request, $pengajuanIzin, StatusPengajuan::Ditolak, $data['catatan_admin'] ?? null);

        return back()->with('success', 'Pengajuan '.$pengajuanIzin->user->name.' ditolak.');
    }

    private function tinjau(Request $request, PengajuanIzin $pengajuanIzin, StatusPengajuan $status, ?string $catatan): void
    {
        $pengajuanIzin->forceFill([
            'status' => $status,
            'catatan_admin' => $catatan,
            'ditinjau_oleh' => $request->user()->id,
            'ditinjau_pada' => now(),
        ])->save();
    }
}
