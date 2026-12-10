@extends('layouts.app')

@section('title', 'Pengajuan Izin')
@section('page-title', 'Persetujuan Izin & Sakit')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h5 class="fw-bold mb-0" style="color:var(--navy)">Daftar Pengajuan Izin &amp; Sakit</h5>
            <small class="text-muted">{{ $jumlahMenunggu }} pengajuan menunggu persetujuan</small>
        </div>

        <div class="btn-group btn-group-sm">
            <a href="{{ route('admin.izin.index') }}" class="btn {{ ! $status ? 'btn-navy' : 'btn-outline-navy' }}">Semua</a>
            @foreach (\App\StatusPengajuan::cases() as $opsi)
                <a href="{{ route('admin.izin.index', ['status' => $opsi->value]) }}"
                   class="btn {{ $status === $opsi->value ? 'btn-navy' : 'btn-outline-navy' }}">
                    {{ $opsi->value }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-kominfo mb-0">
                <thead>
                    <tr>
                        <th>Peserta</th>
                        <th>Tanggal</th>
                        <th class="text-center">Jenis</th>
                        <th>Alasan &amp; Keterangan</th>
                        <th class="text-center">Status</th>
                        <th style="width:260px">Keputusan / Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuan as $izin)
                        <tr>
                            <td class="fw-semibold">{{ $izin->user->name }}</td>
                            <td class="small">{{ $izin->tanggal->translatedFormat('l, d F Y') }}</td>
                            <td class="text-center">
                                <span class="badge-status {{ $izin->jenis === \App\JenisIzin::Sakit ? 'badge-soft-purple' : 'badge-soft-info' }}">
                                    {{ $izin->jenis->value }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $izin->alasan }}</div>
                                @if ($izin->keterangan)
                                    <div class="text-muted small">{{ $izin->keterangan }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge-status {{ $izin->status->badgeClass() }}">
                                    <i class="bi {{ $izin->status->icon() }}"></i> {{ $izin->status->value }}
                                </span>
                            </td>
                            <td>
                                @if ($izin->isMenunggu())
                                    <div class="d-flex flex-column gap-2">
                                        <input type="text" class="form-control form-control-sm catatan-input"
                                               data-id="{{ $izin->id }}" placeholder="Catatan admin (opsional)">
                                        <div class="d-flex gap-1">
                                            <form action="{{ route('admin.izin.setujui', $izin) }}" method="POST" class="flex-fill"
                                                  onsubmit="salinCatatan(this, {{ $izin->id }}); return confirm('Setujui pengajuan {{ $izin->jenis->value }} milik {{ addslashes($izin->user->name) }}?')">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="catatan_admin">
                                                <button type="submit" class="btn btn-sm btn-success w-100">
                                                    <i class="bi bi-check-lg"></i> Setujui
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.izin.tolak', $izin) }}" method="POST" class="flex-fill"
                                                  onsubmit="salinCatatan(this, {{ $izin->id }}); return confirm('Tolak pengajuan milik {{ addslashes($izin->user->name) }}?')">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="catatan_admin">
                                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                                    <i class="bi bi-x-lg"></i> Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <div class="small text-muted">
                                        <div>{{ $izin->catatan_admin ?: 'Tanpa catatan' }}</div>
                                        @if ($izin->peninjau)
                                            <div style="font-size:.75rem">Oleh {{ $izin->peninjau->name }} · {{ $izin->ditinjau_pada?->translatedFormat('d M Y H:i') }}</div>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="bi bi-envelope-open"></i>
                                <div>Belum ada pengajuan izin atau sakit.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pengajuan->hasPages())
            <div class="card-body border-top py-3">
                {{ $pengajuan->links() }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    function salinCatatan(form, id) {
        const input = document.querySelector('.catatan-input[data-id="' + id + '"]');
        if (input) {
            form.querySelector('input[name="catatan_admin"]').value = input.value;
        }
    }
</script>
@endpush
