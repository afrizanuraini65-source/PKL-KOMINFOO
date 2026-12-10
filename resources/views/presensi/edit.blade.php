@extends('layouts.app')

@section('title', 'Edit Presensi')
@section('page-title', 'Edit Presensi Saya')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <a href="{{ route('presensi.index') }}" class="text-decoration-none small">
                <i class="bi bi-arrow-left"></i> Kembali ke Presensi
            </a>

            <div class="card mt-2">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1" style="color:var(--navy)">
                        <i class="bi bi-pencil-square me-1"></i> Ubah Data Presensi
                    </h5>
                    <p class="text-muted small mb-4">
                        {{ $presence->tanggal->translatedFormat('l, d F Y') }} — {{ $presence->user->name }}
                    </p>

                    <form action="{{ route('presensi.update', $presence) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="status" class="form-label fw-semibold">Status Kehadiran</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach ($daftarStatus as $opsi)
                                    <option value="{{ $opsi->value }}" @selected(old('status', $presence->status->value) === $opsi->value)>
                                        {{ $opsi->value }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" rows="3"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="Wajib diisi untuk status Izin atau Sakit...">{{ old('keterangan', $presence->keterangan) }}</textarea>
                            @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('presensi.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-navy"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
