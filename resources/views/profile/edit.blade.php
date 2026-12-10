@extends('layouts.app')

@section('title', 'Profil')
@section('page-title', 'Profil Anggota')

@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header-clean">
                    <h6 class="fw-bold mb-0" style="color:var(--navy)">
                        <i class="bi bi-person-vcard me-1"></i> Informasi Profil &amp; Penempatan
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        @php($tanggalTerdaftar = $user->tanggal_terdaftar ?? $user->created_at)

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="username" class="form-label fw-semibold">Username</label>
                                <input type="text" id="username" name="username"
                                       class="form-control @error('username') is-invalid @enderror"
                                       value="{{ old('username', $user->username) }}" required>
                                @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_terdaftar" class="form-label fw-semibold">Terdaftar Sejak</label>
                                <input type="date" id="tanggal_terdaftar" name="tanggal_terdaftar"
                                       class="form-control @error('tanggal_terdaftar') is-invalid @enderror"
                                       value="{{ old('tanggal_terdaftar', $tanggalTerdaftar?->format('Y-m-d')) }}" required>
                                @error('tanggal_terdaftar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                @if ($tanggalTerdaftar)
                                    <div class="form-text">{{ $tanggalTerdaftar->translatedFormat('d F Y') }}</div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Nama Anggota</label>
                                <input type="text" id="name" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" id="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}"
                                       placeholder="Belum diisi">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="bidang_id" class="form-label fw-semibold">Bidang Penempatan</label>
                                <select id="bidang_id" name="bidang_id" class="form-select @error('bidang_id') is-invalid @enderror" required>
                                    @foreach ($daftarBidang as $bidang)
                                        <option value="{{ $bidang->id }}" @selected(old('bidang_id', $bidangAktifId) == $bidang->id)>
                                            {{ $bidang->nama_bidang }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('bidang_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="asal_instansi" class="form-label fw-semibold">Asal Sekolah / Kampus</label>
                                <input type="text" id="asal_instansi" name="asal_instansi"
                                       class="form-control @error('asal_instansi') is-invalid @enderror"
                                       value="{{ old('asal_instansi', $user->asal_instansi) }}">
                                @error('asal_instansi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nomor_induk" class="form-label fw-semibold">NIS / NIM</label>
                                <input type="text" id="nomor_induk" name="nomor_induk"
                                       class="form-control @error('nomor_induk') is-invalid @enderror"
                                       value="{{ old('nomor_induk', $user->nomor_induk) }}">
                                @error('nomor_induk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-navy">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header-clean">
                    <h6 class="fw-bold mb-0" style="color:var(--navy)">
                        <i class="bi bi-key me-1"></i> Ganti Password
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password"
                                   class="form-control @error('current_password', 'password') is-invalid @enderror" required>
                            @error('current_password', 'password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password Baru</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password', 'password') is-invalid @enderror" required>
                            @error('password', 'password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-outline-navy w-100">
                            <i class="bi bi-shield-check me-1"></i> Perbarui Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
