<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use App\Models\Presence;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        ['dari' => $dari, 'sampai' => $sampai, 'userId' => $userId] = $this->filter($request);

        $rekap = User::query()
            ->peserta()
            ->when($userId, fn (Builder $q) => $q->whereKey($userId))
            ->withRekapPresensi($dari, $sampai)
            ->withCount(['logbooks' => fn ($q) => $q->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])])
            ->orderBy('name')
            ->get();

        $logbooks = $this->logbookQuery($dari, $sampai, $userId)->get();

        return view('admin.laporan.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'userId' => $userId,
            'pesertaTerpilih' => $userId ? User::find($userId) : null,
            'rekap' => $rekap,
            'logbooks' => $logbooks,
            'jumlahHariKerja' => Setting::jumlahHariKerja($dari, $sampai),
            'daftarPeserta' => User::peserta()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Ekspor CSV (dapat dibuka di Microsoft Excel) untuk presensi atau logbook.
     */
    public function ekspor(Request $request, string $jenis): StreamedResponse
    {
        ['dari' => $dari, 'sampai' => $sampai, 'userId' => $userId] = $this->filter($request);

        $namaFile = "laporan-{$jenis}-{$dari->format('Ymd')}-{$sampai->format('Ymd')}.csv";

        return response()->streamDownload(function () use ($jenis, $dari, $sampai, $userId) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF"); // BOM agar karakter terbaca benar di Excel.

            if ($jenis === 'presensi') {
                fputcsv($output, ['No', 'Tanggal', 'Hari', 'Nama Peserta', 'Jam Masuk', 'Jam Pulang', 'Status', 'Keterangan'], ';');

                Presence::with('user')
                    ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
                    ->when($userId, fn (Builder $q) => $q->where('user_id', $userId))
                    ->orderBy('tanggal')
                    ->get()
                    ->values()
                    ->each(function (Presence $p, int $i) use ($output) {
                        fputcsv($output, [
                            $i + 1,
                            $p->tanggal->format('d/m/Y'),
                            $p->tanggal->translatedFormat('l'),
                            $p->user->name,
                            $p->jamMasukSingkat() ?? '-',
                            $p->jamPulangSingkat() ?? '-',
                            $p->status->value,
                            $p->keterangan ?? '',
                        ], ';');
                    });
            } else {
                fputcsv($output, ['No', 'Tanggal', 'Nama Peserta', 'Bidang', 'Judul Kegiatan', 'Deskripsi Kegiatan', 'Status'], ';');

                $this->logbookQuery($dari, $sampai, $userId)
                    ->get()
                    ->values()
                    ->each(function (Logbook $l, int $i) use ($output) {
                        fputcsv($output, [
                            $i + 1,
                            $l->tanggal->format('d/m/Y'),
                            $l->user?->name ?? 'Data lama',
                            $l->bidang?->nama_bidang ?? '-',
                            $l->judul_kegiatan,
                            $l->deskripsi_kegiatan,
                            $l->status,
                        ], ';');
                    });
            }

            fclose($output);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array{dari: Carbon, sampai: Carbon, userId: int|null}
     */
    private function filter(Request $request): array
    {
        $data = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'user_id' => ['nullable', 'integer'],
        ]);

        return [
            'dari' => isset($data['dari']) ? Carbon::parse($data['dari']) : now()->startOfMonth()->startOfDay(),
            'sampai' => isset($data['sampai']) ? Carbon::parse($data['sampai']) : today(),
            'userId' => isset($data['user_id']) ? (int) $data['user_id'] : null,
        ];
    }

    /**
     * @return Builder<Logbook>
     */
    private function logbookQuery(Carbon $dari, Carbon $sampai, ?int $userId): Builder
    {
        return Logbook::with(['user', 'bidang'])
            ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
            ->when($userId, fn (Builder $q) => $q->where('user_id', $userId))
            ->orderBy('tanggal')
            ->orderBy('id');
    }
}
