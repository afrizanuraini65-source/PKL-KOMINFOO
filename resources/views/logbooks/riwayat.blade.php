@extends('layouts.app')

@section('title', 'Riwayat Kegiatan')
@section('page-title', 'Riwayat Kegiatan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h5 class="fw-bold mb-0" style="color:var(--navy)">Timeline Riwayat Kegiatan</h5>
            <small class="text-muted">Menampilkan {{ $jumlah }} kegiatan sesuai periode</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('logbooks.cetak', $filter) }}" target="_blank" class="btn btn-outline-navy btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak Periode Ini
            </a>
            @can('create', \App\Models\Logbook::class)
                <a href="{{ route('logbooks.create') }}" class="btn btn-navy btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Kegiatan
                </a>
            @endcan
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('logbooks.riwayat') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Cari Kegiatan</label>
                    <input type="text" name="search" class="form-control form-control-sm" value="{{ $filter['search'] ?? '' }}" placeholder="Kata kunci...">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted mb-1">Bulan</label>
                    <select name="bulan" class="form-select form-select-sm">
                        <option value="">Semua Bulan</option>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" @selected(($filter['bulan'] ?? '') == $m)>
                                {{ \Illuminate\Support\Carbon::create(null, $m, 1)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted mb-1">Tahun</label>
                    <select name="tahun" class="form-select form-select-sm">
                        <option value="">Semua Tahun</option>
                        @foreach (range(now()->year - 2, now()->year + 1) as $y)
                            <option value="{{ $y }}" @selected(($filter['tahun'] ?? '') == $y)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-navy btn-sm flex-fill"><i class="bi bi-funnel"></i> Filter</button>
                    <a href="{{ route('logbooks.riwayat') }}" class="btn btn-light border btn-sm" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    @forelse ($kelompok as $tanggal => $daftar)
        <div class="mb-4">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge rounded-pill px-3 py-2" style="background:var(--navy)">
                    <i class="bi bi-calendar-event me-1"></i>
                    {{ \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
                </span>
                <small class="text-muted">{{ $daftar->count() }} kegiatan</small>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    @foreach ($daftar as $item)
                        <div class="p-3 {{ ! $loop->last ? 'border-bottom' : '' }} d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="fw-semibold" style="color:var(--navy)">{{ $item->judul_kegiatan }}</div>
                                <div class="text-muted small mt-1" style="white-space:pre-line">{{ $item->deskripsi_kegiatan }}</div>
                            </div>
                            <div class="d-flex flex-column align-items-end gap-2 flex-shrink-0">
                                <span class="badge-status {{ $item->status === 'Selesai' ? 'badge-selesai' : 'badge-proses' }}">
                                    {{ $item->status }}
                                </span>
                                @can('update', $item)
                                    <a href="{{ route('logbooks.edit', $item) }}" class="btn btn-sm btn-light border">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <div class="card">
            <div class="empty-state">
                <i class="bi bi-clock-history"></i>
                <div class="fw-semibold mb-1">Belum ada riwayat kegiatan</div>
                <p class="small mb-0">Tidak ditemukan catatan kegiatan pada periode yang dipilih.</p>
            </div>
        </div>
    @endforelse
@endsection
