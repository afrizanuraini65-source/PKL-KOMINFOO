@extends('layouts.app')

@section('title', 'Presensi')
@section('page-title', 'Presensi Bersama')

@section('content')
    <div class="row g-4 mb-4">
        {{-- Kartu Presensi Pribadi Hari Ini --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h5 class="fw-bold mb-0" style="color:var(--navy)">Presensi Hari Ini</h5>
                            <small class="text-muted">
                                {{ now()->translatedFormat('l, d F Y') }} · Jam masuk {{ $jamMasuk }} WIB (toleransi {{ $toleransi }} menit)
                            </small>
                        </div>
                        @if ($presensiHariIni)
                            <span class="badge-status {{ $presensiHariIni->status->badgeClass() }}">
                                <i class="bi {{ $presensiHariIni->status->icon() }}"></i> {{ $presensiHariIni->status->value }}
                            </span>
                        @else
                            <span class="badge-status badge-soft-secondary">Belum Presensi</span>
                        @endif
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="text-muted small mb-1"><i class="bi bi-box-arrow-in-right me-1"></i>Jam Masuk</div>
                                <div class="fs-5 fw-bold" style="color:var(--navy)">
                                    {{ $presensiHariIni?->jamMasukSingkat() ? $presensiHariIni->jamMasukSingkat().' WIB' : '—' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-light border">
                                <div class="text-muted small mb-1"><i class="bi bi-box-arrow-right me-1"></i>Jam Pulang</div>
                                <div class="fs-5 fw-bold" style="color:var(--navy)">
                                    {{ $presensiHariIni?->jamPulangSingkat() ? $presensiHariIni->jamPulangSingkat().' WIB' : '—' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        @if (! $presensiHariIni)
                            <form action="{{ route('presensi.check-in') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-navy px-4">
                                    <i class="bi bi-fingerprint me-1"></i> Check-in
                                </button>
                            </form>
                        @elseif ($presensiHariIni->jam_masuk && ! $presensiHariIni->sudahCheckOut())
                            <form action="{{ route('presensi.check-out') }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin melakukan check-out sekarang? Setelah check-out, presensi hari ini selesai.')">
                                @csrf
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="bi bi-box-arrow-right me-1"></i> Check-out
                                </button>
                            </form>
                        @else
                            <span class="small text-muted">
                                <i class="bi bi-check-circle-fill text-success me-1"></i>
                                {{ $presensiHariIni->sudahCheckOut() ? 'Presensi hari ini telah selesai.' : 'Status hari ini: '.$presensiHariIni->status->value.'.' }}
                            </span>
                        @endif

                        @if ($presensiHariIni)
                            <a href="{{ route('presensi.edit', $presensiHariIni) }}" class="btn btn-outline-navy btn-sm ms-auto">
                                <i class="bi bi-pencil-square me-1"></i> Edit Presensi Hari Ini
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Catat Izin / Sakit + Pengaturan Jam Masuk --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color:var(--navy)">
                        <i class="bi bi-envelope-paper me-1"></i> Catat Izin / Sakit
                    </h6>
                    <button type="button" class="btn btn-light border btn-sm" data-bs-toggle="modal" data-bs-target="#modalJamKerja">
                        <i class="bi bi-sliders me-1"></i> Jam Masuk
                    </button>
                </div>
                <div class="card-body">
                    <form action="{{ route('presensi.status') }}" method="POST" class="row g-2">
                        @csrf
                        <div class="col-6">
                            <label class="form-label small fw-semibold mb-1">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control form-control-sm @error('tanggal') is-invalid @enderror"
                                   value="{{ old('tanggal', today()->toDateString()) }}" required>
                            @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold mb-1">Status</label>
                            <select name="status" class="form-select form-select-sm @error('status') is-invalid @enderror" required>
                                <option value="Izin" @selected(old('status') === 'Izin')>Izin</option>
                                <option value="Sakit" @selected(old('status') === 'Sakit')>Sakit</option>
                                <option value="Tanpa Keterangan" @selected(old('status') === 'Tanpa Keterangan')>Tanpa Keterangan</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold mb-1">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control form-control-sm @error('keterangan') is-invalid @enderror"
                                   value="{{ old('keterangan') }}" placeholder="Tuliskan alasan izin atau sakit...">
                            @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-outline-navy btn-sm w-100">
                                <i class="bi bi-check2 me-1"></i> Simpan Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Riwayat Presensi Bersama --}}
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('presensi.index') }}" class="row g-2 align-items-end">
                <div class="col-6 col-md-2">
                    <label class="form-label small text-muted mb-1">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ $filter['tanggal'] ?? '' }}">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small text-muted mb-1">Periode</label>
                    <select name="periode" class="form-select form-select-sm">
                        <option value="">Semua Periode</option>
                        @foreach ($daftarPeriode as $kode => $label)
                            <option value="{{ $kode }}" @selected(($filter['periode'] ?? '') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted mb-1">Anggota</label>
                    <select name="user_id" class="form-select form-select-sm">
                        <option value="">Semua Anggota</option>
                        @foreach ($daftarAnggota as $a)
                            <option value="{{ $a->id }}" @selected(($filter['user_id'] ?? '') == $a->id)>{{ $a->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small text-muted mb-1">Bidang</label>
                    <select name="bidang_id" class="form-select form-select-sm">
                        <option value="">Semua Bidang</option>
                        @foreach ($daftarBidang as $b)
                            <option value="{{ $b->id }}" @selected(($filter['bidang_id'] ?? '') == $b->id)>{{ $b->nama_bidang }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-navy btn-sm flex-fill"><i class="bi bi-funnel"></i> Filter</button>
                    <a href="{{ route('presensi.index') }}" class="btn btn-light border btn-sm" title="Reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Presensi Seluruh Anggota --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-kominfo mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Anggota</th>
                        <th>Bidang</th>
                        <th class="text-center">Jam Masuk</th>
                        <th class="text-center">Jam Pulang</th>
                        <th class="text-center">Status</th>
                        <th>Keterangan</th>
                        <th class="text-center col-aksi" style="width:70px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($presences as $row)
                        <tr>
                            <td class="small">{{ $row->tanggal->translatedFormat('d F Y') }}</td>
                            <td class="fw-semibold">{{ $row->user->name }}</td>
                            <td class="small text-muted">{{ $row->user->bidangPenempatan()->nama_bidang }}</td>
                            <td class="text-center small">{{ $row->jamMasukSingkat() ? $row->jamMasukSingkat().' WIB' : '—' }}</td>
                            <td class="text-center small">{{ $row->jamPulangSingkat() ? $row->jamPulangSingkat().' WIB' : '—' }}</td>
                            <td class="text-center">
                                <span class="badge-status {{ $row->status->badgeClass() }}">
                                    <i class="bi {{ $row->status->icon() }}"></i> {{ $row->status->value }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $row->keterangan ?? '—' }}</td>
                            <td class="text-center col-aksi">
                                @can('update', $row)
                                    <a href="{{ route('presensi.edit', $row) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @else
                                    <span class="text-muted small">—</span>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                <i class="bi bi-calendar-x"></i>
                                <div class="fw-semibold mb-1">Belum ada data presensi</div>
                                <div class="small">Tidak ditemukan data presensi sesuai filter yang dipilih.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($presences->hasPages())
            <div class="card-body border-top py-3">
                {{ $presences->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Pengaturan Jam Kerja --}}
    <div class="modal fade" id="modalJamKerja" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('presensi.pengaturan') }}" method="POST" class="modal-content border-0 shadow">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold" style="color:var(--navy)">
                        <i class="bi bi-sliders me-1"></i> Pengaturan Jam Masuk
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label for="jam_masuk" class="form-label small fw-semibold">Jam Masuk (WIB)</label>
                            <input type="time" id="jam_masuk" name="jam_masuk" class="form-control" value="{{ $jamMasuk }}" required>
                        </div>
                        <div class="col-6">
                            <label for="jam_pulang" class="form-label small fw-semibold">Jam Pulang (WIB)</label>
                            <input type="time" id="jam_pulang" name="jam_pulang" class="form-control" value="{{ $jamPulang }}" required>
                        </div>
                        <div class="col-12">
                            <label for="toleransi_terlambat" class="form-label small fw-semibold">Toleransi Keterlambatan (menit)</label>
                            <input type="number" id="toleransi_terlambat" name="toleransi_terlambat" class="form-control" min="0" max="180" value="{{ $toleransi }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-navy btn-sm"><i class="bi bi-save me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
