@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')
    {{-- Kartu statistik harian --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#E7F0FA;color:#0F2C59"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="text-muted small">Peserta Aktif</div>
                        <div class="fs-4 fw-bold">{{ $stats['peserta'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#DDF5E6;color:#166534"><i class="bi bi-check2-circle"></i></div>
                    <div>
                        <div class="text-muted small">Hadir Hari Ini</div>
                        <div class="fs-4 fw-bold">{{ $stats['hadir'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#E2E8F0;color:#334155"><i class="bi bi-hourglass"></i></div>
                    <div>
                        <div class="text-muted small">Belum Presensi</div>
                        <div class="fs-4 fw-bold">{{ $stats['belum'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-6 col-xl">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#FFF4CC;color:#854d0e"><i class="bi bi-alarm"></i></div>
                    <div>
                        <div class="text-muted small">Terlambat</div>
                        <div class="fs-4 fw-bold">{{ $stats['terlambat'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-6 col-xl">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#FEE2E2;color:#991b1b"><i class="bi bi-envelope-exclamation"></i></div>
                    <div>
                        <div class="text-muted small">Izin Menunggu</div>
                        <div class="fs-4 fw-bold">{{ $stats['menunggu'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- Status Presensi Hari Ini --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color:var(--navy)">
                        <i class="bi bi-calendar-check me-1"></i> Presensi Hari Ini ({{ now()->translatedFormat('d M Y') }})
                    </h6>
                    <a href="{{ route('admin.presensi.index') }}" class="btn btn-light border btn-sm">Rekap Lengkap</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-kominfo mb-0">
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th class="text-center">Masuk</th>
                                <th class="text-center">Pulang</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pesertaHariIni as $item)
                                @php($p = $item->presensiHariIni)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $item->name }}</div>
                                        <small class="text-muted">{{ $item->asal_instansi ?? $item->username }}</small>
                                    </td>
                                    <td class="text-center">{{ $p?->jamMasukSingkat() ?? '—' }}</td>
                                    <td class="text-center">{{ $p?->jamPulangSingkat() ?? '—' }}</td>
                                    <td class="text-center">
                                        @if ($p)
                                            <span class="badge-status {{ $p->status->badgeClass() }}">{{ $p->status->value }}</span>
                                        @else
                                            <span class="badge-status badge-soft-secondary">Belum Presensi</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-state">Belum ada peserta aktif.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Pengajuan Izin Menunggu --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color:var(--navy)">
                        <i class="bi bi-envelope-paper me-1"></i> Pengajuan Izin Menunggu
                    </h6>
                    <a href="{{ route('admin.izin.index') }}" class="btn btn-light border btn-sm">Kelola</a>
                </div>
                <div class="card-body p-0">
                    @forelse ($pengajuanMenunggu as $izin)
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold small">{{ $izin->user->name }}</div>
                                <div class="text-muted small">{{ $izin->alasan }}</div>
                                <div class="text-muted mt-1" style="font-size:.76rem">
                                    <span class="badge-status {{ $izin->jenis === \App\JenisIzin::Sakit ? 'badge-soft-purple' : 'badge-soft-info' }} me-1">
                                        {{ $izin->jenis->value }}
                                    </span>
                                    {{ $izin->tanggal->translatedFormat('d F Y') }}
                                </div>
                            </div>
                            <a href="{{ route('admin.izin.index', ['status' => 'Menunggu']) }}" class="btn btn-sm btn-outline-navy">Tinjau</a>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-check2-all"></i>
                            <div class="small">Tidak ada pengajuan izin yang menunggu persetujuan.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Statistik Kehadiran Bulanan --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0" style="color:var(--navy)">
                            <i class="bi bi-bar-chart me-1"></i> Statistik Kehadiran {{ now()->translatedFormat('F Y') }}
                        </h6>
                        <small class="text-muted">Hari kerja berjalan: {{ $hariKerjaBulanIni }} hari</small>
                    </div>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-light border btn-sm">Laporan</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-kominfo mb-0">
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th class="text-center">Hadir</th>
                                <th class="text-center">Terlambat</th>
                                <th class="text-center">Izin</th>
                                <th class="text-center">Sakit</th>
                                <th class="text-center">Alpha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rekapBulanan as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row->name }}</td>
                                    <td class="text-center"><span class="badge-status badge-soft-success">{{ $row->hadir_count }}</span></td>
                                    <td class="text-center"><span class="badge-status badge-soft-warning">{{ $row->terlambat_count }}</span></td>
                                    <td class="text-center"><span class="badge-status badge-soft-info">{{ $row->izin_count }}</span></td>
                                    <td class="text-center"><span class="badge-status badge-soft-purple">{{ $row->sakit_count }}</span></td>
                                    <td class="text-center"><span class="badge-status badge-soft-danger">{{ $row->tanpa_keterangan_count }}</span></td>
                                </tr>
                            @endforeach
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
                        <i class="bi bi-journal-text me-1"></i> Aktivitas Logbook Terbaru
                    </h6>
                    <a href="{{ route('logbooks.index') }}" class="btn btn-light border btn-sm">Semua</a>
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
                            <div class="small">Belum ada aktivitas logbook.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
