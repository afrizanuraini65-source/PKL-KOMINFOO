<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use App\Models\Setting;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class RekapPresensiController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'periode' => ['nullable', 'in:harian,mingguan,bulanan'],
            'tanggal' => ['nullable', 'date'],
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
            'user_id' => ['nullable', 'integer'],
        ]);

        $periode = $filter['periode'] ?? 'harian';
        $tanggal = isset($filter['tanggal']) ? Carbon::parse($filter['tanggal']) : today();
        $bulan = (int) ($filter['bulan'] ?? now()->month);
        $tahun = (int) ($filter['tahun'] ?? now()->year);
        $userId = $filter['user_id'] ?? null;

        [$dari, $sampai] = match ($periode) {
            'harian' => [$tanggal->copy(), $tanggal->copy()],
            'mingguan' => [$tanggal->copy()->startOfWeek(Carbon::MONDAY), $tanggal->copy()->endOfWeek(Carbon::SUNDAY)->startOfDay()],
            'bulanan' => [Carbon::create($tahun, $bulan, 1), Carbon::create($tahun, $bulan, 1)->endOfMonth()->startOfDay()],
        };

        $peserta = User::query()
            ->peserta()
            ->when($userId, fn (Builder $q) => $q->whereKey($userId), fn (Builder $q) => $q->aktif())
            ->with(['presences' => fn ($q) => $q->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])])
            ->withRekapPresensi($dari, $sampai)
            ->orderBy('name')
            ->get()
            ->each(function (User $user) {
                $user->setRelation('presences', $user->presences->keyBy(fn (Presence $p) => $p->tanggal->toDateString()));
            });

        return view('admin.presensi.index', [
            'periode' => $periode,
            'tanggal' => $tanggal,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'userId' => $userId,
            'dari' => $dari,
            'sampai' => $sampai,
            'hari' => collect(CarbonPeriod::create($dari, $sampai)),
            'peserta' => $peserta,
            'daftarPeserta' => User::peserta()->orderBy('name')->get(['id', 'name']),
            'hariKerja' => Setting::hariKerja(),
            'jumlahHariKerja' => Setting::jumlahHariKerja($dari, $sampai),
            'bisaTandai' => $periode === 'harian' && ! $tanggal->isFuture() && Setting::isHariKerja($tanggal),
        ]);
    }

    /**
     * Menandai peserta yang belum presensi pada tanggal tertentu sebagai Tanpa Keterangan.
     */
    public function tandaiTanpaKeterangan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $tanggal = Carbon::parse($data['tanggal']);

        if (! Setting::isHariKerja($tanggal)) {
            return back()->with('error', 'Tanggal tersebut bukan hari kerja.');
        }

        $jumlah = Presence::tandaiTanpaKeterangan($tanggal);

        return back()->with('success', $jumlah > 0
            ? "{$jumlah} peserta ditandai Tanpa Keterangan."
            : 'Semua peserta sudah memiliki data presensi pada tanggal tersebut.');
    }
}
