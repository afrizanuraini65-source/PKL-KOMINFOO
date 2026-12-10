<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Logbook;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LogbookController extends Controller
{
    /**
     * Daftar logbook seluruh anggota (transparan) dengan pencarian & filter lengkap.
     */
    public function index(Request $request): View
    {
        $filter = $this->validatedFilter($request);

        $logbooks = $this->filteredQuery($filter)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('logbooks.index', [
            'logbooks' => $logbooks,
            'filter' => $filter,
            'daftarAnggota' => User::aktif()->orderBy('name')->get(['id', 'name']),
            'daftarBidang' => Bidang::daftarResmi(),
            'daftarPeriode' => config('pkl.periode'),
        ]);
    }

    /**
     * Halaman cetak laporan logbook sesuai filter aktif.
     */
    public function cetak(Request $request): View
    {
        $filter = $this->validatedFilter($request);

        $logbooks = $this->filteredQuery($filter)
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $anggota = ! empty($filter['user_id']) ? User::find($filter['user_id']) : null;
        $bidang = ! empty($filter['bidang_id']) ? Bidang::find($filter['bidang_id']) : null;

        return view('logbooks.cetak', [
            'logbooks' => $logbooks,
            'filter' => $filter,
            'anggota' => $anggota,
            'bidang' => $bidang,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Logbook::class);

        $user = $request->user();

        return view('logbooks.create', [
            'anggota' => $user,
            'daftarBidang' => Bidang::daftarResmi(),
            'defaultBidangId' => $user->bidangPenempatan()->id,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Logbook::class);

        $logbook = new Logbook($this->validated($request));
        $logbook->user_id = $request->user()->id;
        $logbook->save();

        return redirect()->route('logbooks.index')
            ->with('success', 'Kegiatan berhasil ditambahkan ke logbook.');
    }

    public function show(Logbook $logbook): RedirectResponse
    {
        return redirect()->route('logbooks.edit', $logbook);
    }

    public function edit(Logbook $logbook): View
    {
        Gate::authorize('update', $logbook);

        return view('logbooks.edit', [
            'logbook' => $logbook->load('user'),
            'anggota' => $logbook->user,
            'daftarBidang' => Bidang::daftarResmi(),
            'defaultBidangId' => $logbook->bidang_id,
        ]);
    }

    public function update(Request $request, Logbook $logbook): RedirectResponse
    {
        Gate::authorize('update', $logbook);

        $logbook->update($this->validated($request));

        return redirect()->route('logbooks.index')
            ->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    public function destroy(Logbook $logbook): RedirectResponse
    {
        Gate::authorize('delete', $logbook);

        $logbook->delete();

        return redirect()->route('logbooks.index')
            ->with('success', 'Data kegiatan berhasil dihapus.');
    }

    /**
     * @return array{tanggal: string, bidang_id: int|string, judul_kegiatan: string, deskripsi_kegiatan: string, status: string}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'bidang_id' => ['required', 'exists:bidangs,id'],
            'judul_kegiatan' => ['required', 'string', 'max:255'],
            'deskripsi_kegiatan' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'in:Proses,Selesai'],
        ]);
    }

    /**
     * @return array{search?: string|null, user_id?: int|string|null, bidang_id?: int|string|null, tanggal?: string|null, periode?: string|null}
     */
    private function validatedFilter(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'user_id' => ['nullable', 'integer'],
            'bidang_id' => ['nullable', 'integer'],
            'tanggal' => ['nullable', 'date'],
            'periode' => ['nullable', Rule::in(array_keys(config('pkl.periode')))],
        ]);
    }

    /**
     * @param  array<string, mixed>  $filter
     * @return Builder<Logbook>
     */
    private function filteredQuery(array $filter): Builder
    {
        return Logbook::with(['bidang', 'user'])
            ->when(! empty($filter['search']), function (Builder $q) use ($filter) {
                $q->where(function (Builder $q) use ($filter) {
                    $q->where('judul_kegiatan', 'like', "%{$filter['search']}%")
                        ->orWhere('deskripsi_kegiatan', 'like', "%{$filter['search']}%");
                });
            })
            ->when(! empty($filter['user_id']), fn (Builder $q) => $q->where('user_id', $filter['user_id']))
            ->when(! empty($filter['bidang_id']), fn (Builder $q) => $q->where('bidang_id', $filter['bidang_id']))
            ->when(! empty($filter['tanggal']), fn (Builder $q) => $q->whereDate('tanggal', $filter['tanggal']))
            ->when(! empty($filter['periode']), function (Builder $q) use ($filter) {
                [$tahun, $bulan] = explode('-', $filter['periode']);
                $q->whereYear('tanggal', (int) $tahun)->whereMonth('tanggal', (int) $bulan);
            });
    }
}
