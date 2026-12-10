@extends('layouts.app')

@section('title', 'Rekap Presensi')
@section('page-title', 'Rekap Presensi Peserta')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
        <div>
            <h5 class="fw-bold mb-0" style="color:var(--navy)">Rekap Presensi {{ ucfirst($periode) }}</h5>
            <small class="text-muted">
                Periode: {{ $dari->translatedFormat('d F Y') }}
                @if (! $dari->isSameDay($sampai))
                    s.d. {{ $sampai->translatedFormat('d F Y') }}
                @endif
                · Hari kerja: {{ $jumlahHariKerja }} hari
            </small>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if ($bisaTandai)
                <form action="{{ route('admin.presensi.tandai') }}" method="POST"
                      onsubmit="return confirm('Tandai seluruh peserta aktif yang belum presensi pada {{ $tanggal->translatedFormat('d F Y') }} sebagai Tanpa Keterangan?')">
                    @csrf
                    <input type="hidden" name="tanggal" value="{{ $tanggal->toDateString() }}">
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-person-x me-1"></i> Tandai Tanpa Keterangan
                    </button>
                </form>
            @endif
            <button type="button" class="btn btn-outline-navy btn-sm" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak
            </button>
        </div>
    </div>

    {{-- Header cetak --}}
    <div class="print-only text-center mb-3">
        <h5 class="fw-bold mb-0">REKAP PRESENSI {{ strtoupper($periode) }} PESERTA PKL</h5>
        <div>{{ config('pkl.instansi') }} — {{ config('pkl.default_bidang') }}</div>
        <small>Periode: {{ $dari->translatedFormat('d F Y') }}@if (! $dari->isSameDay($sampai)) s.d. {{ $sampai->translatedFormat('d F Y') }}@endif</small>
    </div>

    {{-- Filter periode --}}
    <div class="card mb-4 no-print">
        <div class="card-body">
            <div class="btn-group btn-group-sm mb-3" role="group">
                @foreach (['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'] as $key => $label)
                    <a href="{{ route('admin.presensi.index', ['periode' => $key, 'user_id' => $userId]) }}"
                       class="btn {{ $periode === $key ? 'btn-navy' : 'btn-outline-navy' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.presensi.index') }}" class="row g-2 align-items-end">
                <input type="hidden" name="periode" value="{{ $periode }}">

                @if ($periode === 'bulanan')
                    <div class="col-6 col-md-3">
                        <label class="form-label small text-muted mb-1">Bulan</label>
                        <select name="bulan" class="form-select form-select-sm">
                            @foreach (range(1, 12) as $m)
                                <option value="{{ $m }}" @selected($bulan === $m)>
                                    {{ \Illuminate\Support\Carbon::create(null, $m, 1)->translatedFormat('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small text-muted mb-1">Tahun</label>
                        <select name="tahun" class="form-select form-select-sm">
                            @foreach (range(now()->year - 2, now()->year + 1) as $y)
                                <option value="{{ $y }}" @selected($tahun === $y)>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <div class="col-md-3">
                        <label class="form-label small text-muted mb-1">{{ $periode === 'mingguan' ? 'Pilih Tanggal dalam Minggu' : 'Tanggal' }}</label>
                        <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ $tanggal->toDateString() }}">
                    </div>
                @endif

                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Peserta</label>
                    <select name="user_id" class="form-select form-select-sm">
                        <option value="">Semua Peserta Aktif</option>
                        @foreach ($daftarPeserta as $p)
                            <option value="{{ $p->id }}" @selected($userId == $p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-navy btn-sm"><i class="bi bi-funnel"></i> Tampilkan</button>
                    <a href="{{ route('admin.presensi.index', ['periode' => $periode]) }}" class="btn btn-light border btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Rekap --}}
    <div class="card">
        <div class="table-responsive">
            @if ($periode === 'harian')
                <table class="table table-kominfo mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:50px">No</th>
                            <th>Nama Peserta</th>
                            <th>Bidang</th>
                            <th class="text-center">Jam Masuk</th>
                            <th class="text-center">Jam Pulang</th>
                            <th class="text-center">Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peserta as $item)
                            @php($p = $item->presences->get($tanggal->toDateString()))
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $item->name }}</td>
                                <td class="small">{{ $item->bidangPenempatan()->nama_bidang }}</td>
                                <td class="text-center">{{ $p?->jamMasukSingkat() ? $p->jamMasukSingkat().' WIB' : '—' }}</td>
                                <td class="text-center">{{ $p?->jamPulangSingkat() ? $p->jamPulangSingkat().' WIB' : '—' }}</td>
                                <td class="text-center">
                                    @if ($p)
                                        <span class="badge-status {{ $p->status->badgeClass() }}">{{ $p->status->value }}</span>
                                    @else
                                        <span class="badge-status badge-soft-secondary">Belum Presensi</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $p?->keterangan ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="empty-state">Tidak ada peserta.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            @elseif ($periode === 'mingguan')
                <table class="table table-kominfo mb-0">
                    <thead>
                        <tr>
                            <th>Peserta</th>
                            @foreach ($hari as $tgl)
                                <th class="text-center">
                                    {{ $tgl->translatedFormat('D') }}<br>
                                    <small class="fw-normal opacity-75">{{ $tgl->format('d/m') }}</small>
                                </th>
                            @endforeach
                            <th class="text-center">Total Hadir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peserta as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->name }}</td>
                                @foreach ($hari as $tgl)
                                    @php($p = $item->presences->get($tgl->toDateString()))
                                    <td class="text-center">
                                        @if ($p)
                                            <span class="badge-status {{ $p->status->badgeClass() }}" title="{{ $p->status->value }} {{ $p->jamMasukSingkat() }}">
                                                {{ $p->status->singkatan() }}
                                            </span>
                                        @elseif (! in_array($tgl->dayOfWeekIso, $hariKerja, true))
                                            <span class="text-muted small">·</span>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="text-center fw-bold">{{ $item->hadir_count + $item->terlambat_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="empty-state">Tidak ada peserta.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="table table-kominfo mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:50px">No</th>
                            <th>Nama Peserta</th>
                            <th class="text-center">Hadir</th>
                            <th class="text-center">Terlambat</th>
                            <th class="text-center">Izin</th>
                            <th class="text-center">Sakit</th>
                            <th class="text-center">Tanpa Ket.</th>
                            <th class="text-center">Total Masuk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peserta as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $item->name }}</td>
                                <td class="text-center"><span class="badge-status badge-soft-success">{{ $item->hadir_count }}</span></td>
                                <td class="text-center"><span class="badge-status badge-soft-warning">{{ $item->terlambat_count }}</span></td>
                                <td class="text-center"><span class="badge-status badge-soft-info">{{ $item->izin_count }}</span></td>
                                <td class="text-center"><span class="badge-status badge-soft-purple">{{ $item->sakit_count }}</span></td>
                                <td class="text-center"><span class="badge-status badge-soft-danger">{{ $item->tanpa_keterangan_count }}</span></td>
                                <td class="text-center fw-bold">{{ $item->hadir_count + $item->terlambat_count }} / {{ $jumlahHariKerja }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="empty-state">Tidak ada peserta.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    @if ($periode === 'mingguan')
        <div class="small text-muted mt-2">
            Keterangan singkatan: <strong>H</strong> = Hadir, <strong>T</strong> = Terlambat, <strong>I</strong> = Izin, <strong>S</strong> = Sakit, <strong>A</strong> = Tanpa Keterangan.
        </div>
    @endif
@endsection
