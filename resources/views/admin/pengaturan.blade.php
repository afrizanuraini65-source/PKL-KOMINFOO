@extends('layouts.app')

@section('title', 'Pengaturan Jam Kerja')
@section('page-title', 'Pengaturan Jam Kerja')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header-clean">
                    <h6 class="fw-bold mb-0" style="color:var(--navy)">
                        <i class="bi bi-sliders me-1"></i> Konfigurasi Jam Kerja &amp; Keterlambatan
                    </h6>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-4">
                        Pengaturan ini menentukan batas waktu check-in agar sistem otomatis menandai peserta sebagai <strong>Hadir</strong> atau <strong>Terlambat</strong>.
                    </p>

                    <form action="{{ route('admin.pengaturan.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="jam_masuk" class="form-label fw-semibold">Jam Masuk (WIB)</label>
                                <input type="time" id="jam_masuk" name="jam_masuk"
                                       class="form-control @error('jam_masuk') is-invalid @enderror"
                                       value="{{ old('jam_masuk', $jamMasuk) }}" required>
                                @error('jam_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="jam_pulang" class="form-label fw-semibold">Jam Pulang (WIB)</label>
                                <input type="time" id="jam_pulang" name="jam_pulang"
                                       class="form-control @error('jam_pulang') is-invalid @enderror"
                                       value="{{ old('jam_pulang', $jamPulang) }}" required>
                                @error('jam_pulang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="toleransi_terlambat" class="form-label fw-semibold">Toleransi (menit)</label>
                                <input type="number" id="toleransi_terlambat" name="toleransi_terlambat" min="0" max="180"
                                       class="form-control @error('toleransi_terlambat') is-invalid @enderror"
                                       value="{{ old('toleransi_terlambat', $toleransi) }}" required>
                                @error('toleransi_terlambat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold d-block">Hari Kerja</label>
                                @php($terpilih = old('hari_kerja', $hariKerja))
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach ($namaHari as $iso => $nama)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="hari_kerja[]"
                                                   id="hari_{{ $iso }}" value="{{ $iso }}"
                                                   @checked(in_array($iso, $terpilih))>
                                            <label class="form-check-label" for="hari_{{ $iso }}">{{ $nama }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                @error('hari_kerja') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-navy">
                                <i class="bi bi-save me-1"></i> Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
