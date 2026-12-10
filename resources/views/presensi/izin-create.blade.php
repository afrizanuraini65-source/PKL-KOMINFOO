@extends('layouts.app')

@section('title', 'Ajukan Izin / Sakit')
@section('page-title', 'Pengajuan Izin / Sakit')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <a href="{{ route('presensi.index') }}" class="text-decoration-none small">
                <i class="bi bi-arrow-left"></i> Kembali ke Presensi
            </a>

            <div class="card mt-2">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1" style="color:var(--navy)">
                        <i class="bi bi-envelope-paper me-1"></i> Formulir Pengajuan Izin / Sakit
                    </h5>
                    <p class="text-muted small mb-4">Pengajuan akan ditinjau oleh admin sebelum tercatat pada presensi.</p>

                    <form action="{{ route('izin.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                                <input type="date" id="tanggal" name="tanggal"
                                       class="form-control @error('tanggal') is-invalid @enderror"
                                       value="{{ old('tanggal', today()->toDateString()) }}" required>
                                @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="jenis" class="form-label fw-semibold">Jenis Pengajuan</label>
                                <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                                    @foreach ($jenisIzin as $opsi)
                                        <option value="{{ $opsi->value }}" @selected(old('jenis') === $opsi->value)>
                                            {{ $opsi->value }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="alasan" class="form-label fw-semibold">Alasan</label>
                                <input type="text" id="alasan" name="alasan" maxlength="255"
                                       class="form-control @error('alasan') is-invalid @enderror"
                                       value="{{ old('alasan') }}"
                                       placeholder="Contoh: Pemeriksaan kesehatan / Keperluan keluarga" required>
                                @error('alasan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="keterangan" class="form-label fw-semibold">Keterangan Tambahan <span class="text-muted fw-normal">(opsional)</span></label>
                                <textarea id="keterangan" name="keterangan" rows="4"
                                          class="form-control @error('keterangan') is-invalid @enderror"
                                          placeholder="Tuliskan keterangan tambahan bila diperlukan...">{{ old('keterangan') }}</textarea>
                                @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('presensi.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-navy">
                                <i class="bi bi-send me-1"></i> Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
