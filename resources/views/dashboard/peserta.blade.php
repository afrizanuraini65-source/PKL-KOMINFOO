@extends('layouts.app')

@section('title', 'Dashboard Peserta')
@section('page-title', 'Dashboard Peserta')

@section('content')
    {{-- Banner sapaan & aksi presensi hari ini --}}
    <div class="card mb-4 overflow-hidden">
        <div class="card-body p-4" style="background:linear-gradient(120deg, #0F2C59 0%, #1D5D9B 100%); color:#fff">
            <div class="row align-items-center g-3">
                <div class="col-lg-7">
                    <div class="small opacity-75 mb-1">
                        <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
                    </div>
                    <h4 class="fw-bold mb-1">Halo, {{ $user->name }}!</h4>
                    <div class="small opacity-90">
                        <i class="bi bi-building me-1"></i>{{ $bidang->nama_bidang }} — Diskominfo Kabupaten Banyumas
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="bg-white text-dark rounded-3 p-3 shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-semibold text-muted">Status Presensi Hari Ini</span>
                            @if ($presensiHariIni)
                                <span class="badge-status {{ $presensiHariIni->status->badgeClass() }}">
                                    <i class="bi {{ $presensiHariIni->status->icon() }}"></i>
                                    {{ $presensiHariIni->status->value }}
                                </span>
                            @else
                                <span class="badge-status badge-soft-secondary">
                                    <i class="bi bi-dash-circle"></i> Belum Presensi
                                </span>
                            @endif
                        </div>

                        <div class="row g-2 text-center mb-3">
                            <div class="col-6">
                                <div class="border rounded-2 py-2 bg-light">
                                    <div class="text-muted" style="font-size:.72rem">Check-in (Batas {{ $jamMasuk }})</div>
                                    <div class="fw-bold fs-6">{{ $presensiHariIni?->jamMasukSingkat() ? $presensiHariIni->jamMasukSingkat().' WIB' : '—' }}</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded-2 py-2 bg-light">
                                    <div class="text-muted" style="font-size:.72rem">Check-out</div>
                                    <div class="fw-bold fs-6">{{ $presensiHariIni?->jamPulangSingkat() ? $presensiHariIni->jamPulangSingkat().' WIB' : '—' }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            @if (! $presensiHariIni)
                                <form action="{{ route('presensi.check-in') }}" method="POST" class="flex-fill">
                                    @csrf
                                    <button type="submit" class="btn btn-navy btn-sm w-100">
                                        <i class="bi bi-box-arrow-in-right me-1"></i> Check-in Sekarang
                                    </button>
                                </form>
                                <a href="{{ route('izin.create') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-envelope-paper"></i> Izin/Sakit
                                </a>
                            @elseif ($presensiHariIni->jam_masuk && ! $presensiHariIni->sudahCheckOut())
                                <form action="{{ route('presensi.check-out') }}" method="POST" class="flex-fill"
                                      onsubmit="return confirm('Yakin ingin melakukan check-out sekarang? Presensi hari ini tidak dapat diubah setelah check-out.')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm w-100">
                                        <i class="bi bi-box-arrow-right me-1"></i> Check-out Sekarang
                                    </button>
                                </form>
                            @else
                                <div class="small text-muted text-center w-100 py-1">
                                    <i class="bi bi-check2-all text-success me-1"></i>
                                    {{ $presensiHariIni->sudahCheckOut() ? 'Presensi hari ini telah selesai.' : 'Tercatat '.$presensiHariIni->status->value.' hari ini.' }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 4 Kartu Statistik Ringkas --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#DDF5E6;color:#166534"><i class="bi bi-calendar2-check"></i></div>
                    <div>
                        <div class="text-muted small">Hadir Bulan Ini</div>
                        <div class="fs-4 fw-bold">{{ $stats['hadir'] }} <span class="fs-6 fw-normal text-muted">hari</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#E0F2FE;color:#075985"><i class="bi bi-envelope-paper"></i></div>
                    <div>
                        <div class="text-muted small">Total Izin</div>
                        <div class="fs-4 fw-bold">{{ $stats['izin'] }} <span class="fs-6 fw-normal text-muted">hari</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#F3E8FF;color:#6b21a8"><i class="bi bi-bandaid"></i></div>
                    <div>
                        <div class="text-muted small">Total Sakit</div>
                        <div class="fs-4 fw-bold">{{ $stats['sakit'] }} <span class="fs-6 fw-normal text-muted">hari</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#E7F0FA;color:#0F2C59"><i class="bi bi-journal-text"></i></div>
                    <div>
                        <div class="text-muted small">Total Logbook</div>
                        <div class="fs-4 fw-bold">{{ $stats['logbook'] }} <span class="fs-6 fw-normal text-muted">kegiatan</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Logbook Terbaru --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color:var(--navy)">
                        <i class="bi bi-journal-bookmark me-1"></i> Aktivitas Logbook Terbaru
                    </h6>
                    <div class="d-flex gap-2">
                        <a href="{{ route('logbooks.create') }}" class="btn btn-navy btn-sm">
                            <i class="bi bi-plus-lg"></i> Tambah
                        </a>
                        <a href="{{ route('logbooks.index') }}" class="btn btn-light border btn-sm">Semua</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @forelse ($logbookTerbaru as $item)
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold">{{ $item->judul_kegiatan }}</div>
                                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($item->deskripsi_kegiatan, 95) }}</div>
                                <div class="text-muted mt-1" style="font-size:.76rem">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $item->tanggal->translatedFormat('d F Y') }}
                                </div>
                            </div>
                            <span class="badge-status {{ $item->status === 'Selesai' ? 'badge-selesai' : 'badge-proses' }}">
                                {{ $item->status }}
                            </span>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-journal-x"></i>
                            <div class="fw-semibold mb-1">Belum ada catatan logbook</div>
                            <p class="small mb-3">Mulai catat kegiatan PKL harian Anda sekarang.</p>
                            <a href="{{ route('logbooks.create') }}" class="btn btn-navy btn-sm">
                                <i class="bi bi-plus-lg me-1"></i> Isi Logbook Pertama
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Ringkasan Kehadiran Teman Satu Bidang --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color:var(--navy)">
                        <i class="bi bi-people me-1"></i> Kehadiran Teman Satu Bidang
                    </h6>
                    <span class="badge bg-light text-muted border">Hari Ini</span>
                </div>
                <div class="card-body p-0">
                    @forelse ($teman as $rekan)
                        @php($p = $rekan->presensiHariIni)
                        <div class="px-3 py-2.5 border-bottom d-flex align-items-center justify-content-between gap-2" style="padding-top:.75rem;padding-bottom:.75rem">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="avatar-circle">{{ $rekan->inisial() }}</span>
                                <div class="overflow-hidden lh-sm">
                                    <div class="fw-semibold small text-truncate">{{ $rekan->name }}</div>
                                    <small class="text-muted" style="font-size:.75rem">
                                        @if ($p?->jamMasukSingkat())
                                            Masuk {{ $p->jamMasukSingkat() }} WIB
                                            @if ($p->jamPulangSingkat())
                                                · Pulang {{ $p->jamPulangSingkat() }}
                                            @endif
                                        @else
                                            Hadir bulan ini: {{ $rekan->hadir_bulan_ini_count }} hari
                                        @endif
                                    </small>
                                </div>
                            </div>
                            @if ($p)
                                <span class="badge-status {{ $p->status->badgeClass() }}">{{ $p->status->value }}</span>
                            @else
                                <span class="badge-status badge-soft-secondary">Belum</span>
                            @endif
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <div class="small">Belum ada teman satu bidang lainnya.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
