@extends('layouts.app')

@section('title', 'Logbook')
@section('page-title', 'Logbook Kegiatan Bersama')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
        <div>
            <h5 class="fw-bold mb-0" style="color:var(--navy)">Daftar Kegiatan Logbook PKL</h5>
            <small class="text-muted">Transparan untuk seluruh anggota · Edit &amp; hapus hanya untuk kegiatan milik sendiri</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('logbooks.cetak', request()->query()) }}" target="_blank" class="btn btn-outline-navy btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak
            </a>
            <a href="{{ route('logbooks.create') }}" class="btn btn-navy btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kegiatan
            </a>
        </div>
    </div>

    {{-- Pencarian & Filter --}}
    <div class="card mb-4 no-print">
        <div class="card-body">
            <form method="GET" action="{{ route('logbooks.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4 col-lg-3">
                    <label class="form-label small text-muted mb-1">Cari Judul Kegiatan</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" value="{{ $filter['search'] ?? '' }}"
                               placeholder="Kata kunci...">
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <label class="form-label small text-muted mb-1">Anggota</label>
                    <select name="user_id" class="form-select form-select-sm">
                        <option value="">Semua Anggota</option>
                        @foreach ($daftarAnggota as $a)
                            <option value="{{ $a->id }}" @selected(($filter['user_id'] ?? '') == $a->id)>{{ $a->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <label class="form-label small text-muted mb-1">Bidang</label>
                    <select name="bidang_id" class="form-select form-select-sm">
                        <option value="">Semua Bidang</option>
                        @foreach ($daftarBidang as $b)
                            <option value="{{ $b->id }}" @selected(($filter['bidang_id'] ?? '') == $b->id)>{{ $b->nama_bidang }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <label class="form-label small text-muted mb-1">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ $filter['tanggal'] ?? '' }}">
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <label class="form-label small text-muted mb-1">Periode</label>
                    <select name="periode" class="form-select form-select-sm">
                        <option value="">Semua Periode</option>
                        @foreach ($daftarPeriode as $kode => $label)
                            <option value="{{ $kode }}" @selected(($filter['periode'] ?? '') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-1 d-flex gap-1">
                    <button type="submit" class="btn btn-navy btn-sm flex-fill" title="Filter"><i class="bi bi-funnel"></i></button>
                    <a href="{{ route('logbooks.index') }}" class="btn btn-light border btn-sm" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Logbook --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-kominfo mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width:48px">No</th>
                        <th style="width:135px">Tanggal</th>
                        <th style="width:165px">Nama Anggota</th>
                        <th style="width:200px">Bidang</th>
                        <th>Judul &amp; Deskripsi Kegiatan</th>
                        <th class="text-center" style="width:105px">Status</th>
                        <th class="text-center col-aksi" style="width:105px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logbooks as $logbook)
                        <tr>
                            <td class="text-center small">{{ $logbooks->firstItem() + $loop->index }}</td>
                            <td class="small">{{ $logbook->tanggal->translatedFormat('d F Y') }}</td>
                            <td>
                                @if ($logbook->user)
                                    <div class="fw-semibold small">{{ $logbook->user->name }}</div>
                                @else
                                    <span class="badge-status badge-soft-secondary">Data lama</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $logbook->bidang?->nama_bidang ?? '—' }}</td>
                            <td>
                                <div class="fw-semibold">{{ $logbook->judul_kegiatan }}</div>
                                <div class="text-muted small" style="white-space:pre-line">{{ $logbook->deskripsi_kegiatan }}</div>
                            </td>
                            <td class="text-center">
                                @if ($logbook->status === 'Selesai')
                                    <span class="badge-status badge-selesai"><i class="bi bi-check-circle"></i> Selesai</span>
                                @else
                                    <span class="badge-status badge-proses"><i class="bi bi-clock"></i> Proses</span>
                                @endif
                            </td>
                            <td class="text-center col-aksi">
                                @if (auth()->user()->can('update', $logbook) || auth()->user()->can('delete', $logbook))
                                    <div class="d-inline-flex gap-1">
                                        @can('update', $logbook)
                                            <a href="{{ route('logbooks.edit', $logbook) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        @endcan
                                        @can('delete', $logbook)
                                            <form action="{{ route('logbooks.destroy', $logbook) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus kegiatan &quot;{{ addslashes($logbook->judul_kegiatan) }}&quot;?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <div class="fw-semibold mb-1">Belum ada data logbook</div>
                                <div class="small">
                                    {{ request()->query() ? 'Tidak ada kegiatan yang sesuai dengan filter.' : 'Mulai tambahkan catatan kegiatan PKL harian.' }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logbooks->hasPages())
            <div class="card-body border-top py-3">
                {{ $logbooks->links() }}
            </div>
        @endif
    </div>
@endsection
