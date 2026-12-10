@php($isEdit = $user->exists)

@if ($errors->any())
    <div class="alert alert-danger border-0 small">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali data peserta berikut:
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-12">
        <label class="form-label small fw-semibold text-muted">Bidang Penempatan</label>
        <input type="text" class="form-control bg-light" value="{{ $bidang->nama_bidang }}" readonly>
    </div>

    <div class="col-md-6">
        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $user->name) }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="username" class="form-label fw-semibold">Username</label>
        <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror"
               value="{{ old('username', $user->username) }}" placeholder="contoh: peserta1" required>
        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label fw-semibold">Email</label>
        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $user->email) }}" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="nomor_induk" class="form-label fw-semibold">NIS / NIM <span class="text-muted fw-normal">(opsional)</span></label>
        <input type="text" id="nomor_induk" name="nomor_induk" class="form-control @error('nomor_induk') is-invalid @enderror"
               value="{{ old('nomor_induk', $user->nomor_induk) }}">
        @error('nomor_induk') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="asal_instansi" class="form-label fw-semibold">Asal Sekolah / Kampus <span class="text-muted fw-normal">(opsional)</span></label>
        <input type="text" id="asal_instansi" name="asal_instansi" class="form-control @error('asal_instansi') is-invalid @enderror"
               value="{{ old('asal_instansi', $user->asal_instansi) }}" placeholder="Contoh: SMK Negeri 1 Purwokerto">
        @error('asal_instansi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="password" class="form-label fw-semibold">
            Password @if ($isEdit) <span class="text-muted fw-normal">(kosongkan jika tidak diubah)</span> @endif
        </label>
        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
               @required(! $isEdit)>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
               @required(! $isEdit)>
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                   @checked(old('is_active', $user->is_active ?? true))>
            <label class="form-check-label fw-semibold" for="is_active">Akun Aktif (peserta dapat login)</label>
        </div>
    </div>
</div>
