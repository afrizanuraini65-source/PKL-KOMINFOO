{{-- Form bersama untuk create & edit logbook dengan pilihan 4 bidang (default: Bidang Aplikasi Informatika) --}}
@php($logbook = $logbook ?? null)

@if ($errors->any())
    <div class="alert alert-danger border-0 small">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali isian form berikut:
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-5">
        <label for="tanggal" class="form-label fw-semibold">Tanggal Kegiatan</label>
        <input type="date" id="tanggal" name="tanggal" max="{{ today()->toDateString() }}"
               class="form-control @error('tanggal') is-invalid @enderror"
               value="{{ old('tanggal', $logbook?->tanggal?->format('Y-m-d') ?? today()->toDateString()) }}" required>
        @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-7">
        <label class="form-label small fw-semibold text-muted">Nama Anggota</label>
        <input type="text" class="form-control bg-light" value="{{ $anggota?->name ?? auth()->user()->name }}" readonly>
    </div>

    <div class="col-12">
        <label for="bidang_id" class="form-label fw-semibold">Bidang Penempatan</label>
        <select id="bidang_id" name="bidang_id" class="form-select @error('bidang_id') is-invalid @enderror" required>
            @foreach ($daftarBidang as $bidang)
                <option value="{{ $bidang->id }}" @selected(old('bidang_id', $defaultBidangId) == $bidang->id)>
                    {{ $bidang->nama_bidang }}
                </option>
            @endforeach
        </select>
        @error('bidang_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="judul_kegiatan" class="form-label fw-semibold">Judul Kegiatan</label>
        <input type="text" id="judul_kegiatan" name="judul_kegiatan" maxlength="255"
               class="form-control @error('judul_kegiatan') is-invalid @enderror"
               value="{{ old('judul_kegiatan', $logbook?->judul_kegiatan) }}"
               placeholder="Contoh: Pengembangan fitur presensi harian" required>
        @error('judul_kegiatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi_kegiatan" class="form-label fw-semibold">Deskripsi Kegiatan</label>
        <textarea id="deskripsi_kegiatan" name="deskripsi_kegiatan" rows="5"
                  class="form-control @error('deskripsi_kegiatan') is-invalid @enderror"
                  placeholder="Jelaskan rincian kegiatan yang dikerjakan..." required>{{ old('deskripsi_kegiatan', $logbook?->deskripsi_kegiatan) }}</textarea>
        @error('deskripsi_kegiatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold d-block">Status Kegiatan</label>
        @php($status = old('status', $logbook?->status ?? 'Selesai'))
        @foreach (['Selesai', 'Proses'] as $opsi)
            <div class="form-check form-check-inline">
                <input class="form-check-input @error('status') is-invalid @enderror" type="radio"
                       name="status" id="status_{{ $opsi }}" value="{{ $opsi }}" @checked($status === $opsi)>
                <label class="form-check-label" for="status_{{ $opsi }}">{{ $opsi }}</label>
            </div>
        @endforeach
        @error('status') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>
</div>
