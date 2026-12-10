@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- Sapaan & aksi cepat presensi hari ini --}}
    <div class="card mb-4 overflow-hidden">
        <div class="card-body p-4" style="background:linear-gradient(120deg, #0F2C59 0%, #1D5D9B 100%); color:#fff">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <div class="small opacity-75 mb-1">
                        <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
                    </div>
                    <h4 class="fw-bold mb-1">Halo, {{ $user->name }}!</h4>
                    <div class="small opacity-90">
                        <i class="bi bi-building me-1"></i>{{ $bidang->nama_bidang }} — Diskominfo Kabupaten Banyumas
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    @if (! $presensiHariIni)
                        <form action="{{ route('presensi.check-in') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-light fw-semibold text-dark px-3">
                                <i class="bi bi-fingerprint me-1"></i> Check-in Hari Ini
                            </button>
                        </form>
                    @elseif ($presensiHariIni->jam_masuk && ! $presensiHariIni->sudahCheckOut())
                        <form action="{{ route('presensi.check-out') }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin melakukan check-out sekarang?')">
                            @csrf
                            <button type="submit" class="btn btn-success fw-semibold px-3">
                                <i class="bi bi-box-arrow-right me-1"></i> Check-out ({{ $presensiHariIni->jamMasukSingkat() }} WIB)
                            </button>
                        </form>
                    @else
                        <span class="badge bg-white text-dark px-3 py-2 fw-semibold">
                            <i class="bi bi-check-circle-fill text-success me-1"></i>
                            Presensi hari ini: {{ $presensiHariIni->status->value }}
                            @if ($presensiHariIni->jamMasukSingkat())
                                ({{ $presensiHariIni->jamMasukSingkat() }}–{{ $presensiHariIni->jamPulangSingkat() ?? '...' }})
                            @endif
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- 4 Ringkasan Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#E7F0FA;color:#0F2C59"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="text-muted small">Total Anggota</div>
                        <div class="fs-4 fw-bold">{{ $stats['total_anggota'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#DDF5E6;color:#166534"><i class="bi bi-check2-circle"></i></div>
                    <div>
                        <div class="text-muted small">Sudah Presensi</div>
                        <div class="fs-4 fw-bold">{{ $stats['sudah_presensi'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#FFF4CC;color:#854d0e"><i class="bi bi-hourglass-split"></i></div>
                    <div>
                        <div class="text-muted small">Belum Presensi</div>
                        <div class="fs-4 fw-bold">{{ $stats['belum_presensi'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#E0F2FE;color:#075985"><i class="bi bi-journal-text"></i></div>
                    <div>
                        <div class="text-muted small">Logbook Bulan Ini</div>
                        <div class="fs-4 fw-bold">{{ $stats['logbook_bulan_ini'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Presensi Hari Ini --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color:var(--navy)">
                        <i class="bi bi-calendar-check me-1"></i> Presensi Hari Ini
                    </h6>
                    <a href="{{ route('presensi.index') }}" class="btn btn-light border btn-sm">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-kominfo mb-0">
                        <thead>
                            <tr>
                                <th>Nama Anggota</th>
                                <th>Bidang</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Masuk</th>
                                <th class="text-center">Pulang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($anggotaHariIni as $item)
                                @php($p = $item->presensiHariIni)
                                <tr>
                                    <td class="fw-semibold">{{ $item->name }}</td>
                                    <td class="small text-muted">{{ $item->bidangPenempatan()->nama_bidang }}</td>
                                    <td class="text-center">
                                        @if ($p)
                                            <span class="badge-status {{ $p->status->badgeClass() }}">{{ $p->status->value }}</span>
                                        @else
                                            <span class="badge-status badge-soft-secondary">Belum</span>
                                        @endif
                                    </td>
                                    <td class="text-center small">{{ $p?->jamMasukSingkat() ?? '—' }}</td>
                                    <td class="text-center small">{{ $p?->jamPulangSingkat() ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="empty-state">Belum ada anggota terdaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Aktivitas Logbook Terbaru --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color:var(--navy)">
                        <i class="bi bi-journal-bookmark me-1"></i> Aktivitas Logbook Terbaru
                    </h6>
                    <div class="d-flex gap-1">
                        <a href="{{ route('logbooks.create') }}" class="btn btn-navy btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
                        <a href="{{ route('logbooks.index') }}" class="btn btn-light border btn-sm">Semua</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @forelse ($logbookTerbaru as $item)
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold small">{{ $item->judul_kegiatan }}</div>
                                <div class="text-muted" style="font-size:.78rem">
                                    {{ $item->user?->name ?? 'Data lama' }} · {{ $item->tanggal->translatedFormat('d M Y') }}
                                </div>
                            </div>
                            <span class="badge-status {{ $item->status === 'Selesai' ? 'badge-selesai' : 'badge-proses' }}">
                                {{ $item->status }}
                            </span>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-journal-x"></i>
                            <div class="small">Belum ada kegiatan logbook.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
