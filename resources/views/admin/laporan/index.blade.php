@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Rekapitulasi & Laporan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
        <div>
            <h5 class="fw-bold mb-0" style="color:var(--navy)">Laporan Presensi &amp; Logbook PKL</h5>
            <small class="text-muted">
                Periode {{ $dari->translatedFormat('d F Y') }} s.d. {{ $sampai->translatedFormat('d F Y') }}
                · Hari kerja: {{ $jumlahHariKerja }} hari
            </small>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.laporan.ekspor', ['jenis' => 'presensi'] + request()->query()) }}" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor Presensi (CSV)
            </a>
            <a href="{{ route('admin.laporan.ekspor', ['jenis' => 'logbook'] + request()->query()) }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor Logbook (CSV)
            </a>
            <button type="button" class="btn btn-navy btn-sm" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    {{-- Header cetak --}}
    <div class="print-only text-center mb-4">
        <h5 class="fw-bold mb-0">LAPORAN REKAPITULASI PRESENSI &amp; LOGBOOK PKL</h5>
        <div>{{ config('pkl.instansi') }} — {{ config('pkl.default_bidang') }}</div>
        <small>
            Periode: {{ $dari->translatedFormat('d F Y') }} s.d. {{ $sampai->translatedFormat('d F Y') }}
            @if ($pesertaTerpilih) · Peserta: {{ $pesertaTerpilih->name }} @endif
        </small>
    </div>

    {{-- Filter laporan --}}
    <div class="card mb-4 no-print">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted mb-1">Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control form-control-sm" value="{{ $dari->toDateString() }}">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control form-control-sm" value="{{ $sampai->toDateString() }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Peserta</label>
                    <select name="user_id" class="form-select form-select-sm">
                        <option value="">Semua Peserta</option>
                        @foreach ($daftarPeserta as $p)
                            <option value="{{ $p->id }}" @selected($userId == $p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-navy btn-sm flex-fill"><i class="bi bi-funnel"></i> Terapkan</button>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-light border btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Rekap Kehadiran per Peserta --}}
    <div class="card mb-4">
        <div class="card-header-clean">
            <h6 class="fw-bold mb-0" style="color:var(--navy)">
                <i class="bi bi-person-check me-1"></i> Rekap Kehadiran Setiap Peserta
            </h6>
        </div>
        <div class="table-responsive">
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
                        <th class="text-center">Logbook</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekap as $row)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $row->name }}</td>
                            <td class="text-center">{{ $row->hadir_count }}</td>
                            <td class="text-center">{{ $row->terlambat_count }}</td>
                            <td class="text-center">{{ $row->izin_count }}</td>
                            <td class="text-center">{{ $row->sakit_count }}</td>
                            <td class="text-center">{{ $row->tanpa_keterangan_count }}</td>
                            <td class="text-center fw-bold">{{ $row->hadir_count + $row->terlambat_count }}</td>
                            <td class="text-center fw-bold">{{ $row->logbooks_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="empty-state">Tidak ada data peserta.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Rekap Kegiatan Logbook --}}
    <div class="card">
        <div class="card-header-clean d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0" style="color:var(--navy)">
                <i class="bi bi-journal-text me-1"></i> Rekap Kegiatan Logbook ({{ $logbooks->count() }} kegiatan)
            </h6>
        </div>
        <div class="table-responsive">
            <table class="table table-kominfo mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width:50px">No</th>
                        <th style="width:130px">Tanggal</th>
                        <th style="width:170px">Peserta</th>
                        <th>Judul &amp; Deskripsi Kegiatan</th>
                        <th class="text-center" style="width:100px">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logbooks as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->tanggal->translatedFormat('d F Y') }}</td>
                            <td class="fw-semibold small">{{ $item->user?->name ?? 'Data lama' }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->judul_kegiatan }}</div>
                                <div class="text-muted small" style="white-space:pre-line">{{ $item->deskripsi_kegiatan }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge-status {{ $item->status === 'Selesai' ? 'badge-selesai' : 'badge-proses' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="bi bi-journal-x"></i>
                                <div>Tidak ada kegiatan logbook pada periode ini.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
