@extends('layouts.app')

@section('title', 'Data Peserta')
@section('page-title', 'Data Peserta PKL')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h5 class="fw-bold mb-0" style="color:var(--navy)">Manajemen Akun Peserta PKL</h5>
            <small class="text-muted">{{ config('pkl.default_bidang') }}</small>
        </div>
        <a href="{{ route('admin.peserta.create') }}" class="btn btn-navy">
            <i class="bi bi-person-plus me-1"></i> Tambah Peserta
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-kominfo mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width:50px">No</th>
                        <th>Nama &amp; Instansi</th>
                        <th>Username &amp; Email</th>
                        <th>Bidang Penempatan</th>
                        <th class="text-center">Hadir Bulan Ini</th>
                        <th class="text-center">Logbook</th>
                        <th class="text-center">Status Akun</th>
                        <th class="text-center" style="width:110px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peserta as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar-circle">{{ $item->inisial() }}</span>
                                    <div>
                                        <div class="fw-semibold">{{ $item->name }}</div>
                                        <small class="text-muted">
                                            {{ $item->asal_instansi ?? 'Instansi belum diisi' }}
                                            @if ($item->nomor_induk)
                                                · {{ $item->nomor_induk }}
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td class="small">
                                <div class="fw-semibold">{{ $item->username }}</div>
                                <div class="text-muted">{{ $item->email }}</div>
                            </td>
                            <td class="small">{{ $item->bidangPenempatan()->nama_bidang }}</td>
                            <td class="text-center"><span class="badge-status badge-soft-success">{{ $item->hadir_bulan_ini_count }} hari</span></td>
                            <td class="text-center"><span class="badge-status badge-soft-info">{{ $item->logbooks_count }}</span></td>
                            <td class="text-center">
                                @if ($item->is_active)
                                    <span class="badge-status badge-soft-success"><i class="bi bi-check-circle"></i> Aktif</span>
                                @else
                                    <span class="badge-status badge-soft-danger"><i class="bi bi-slash-circle"></i> Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.peserta.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.peserta.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Hapus akun peserta &quot;{{ addslashes($item->name) }}&quot;? Data presensi dan izin peserta ini akan ikut terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                <i class="bi bi-people"></i>
                                <div>Belum ada akun peserta PKL.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
