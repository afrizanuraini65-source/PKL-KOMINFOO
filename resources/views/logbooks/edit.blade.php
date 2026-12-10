@extends('layouts.app')

@section('title', 'Edit Kegiatan')
@section('page-title', 'Edit Kegiatan Logbook')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('logbooks.index') }}" class="text-decoration-none small">
                <i class="bi bi-arrow-left"></i> Kembali ke Logbook
            </a>
            <div class="card mt-2">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4" style="color:var(--navy)">
                        <i class="bi bi-pencil-square me-1"></i> Ubah Kegiatan
                    </h5>

                    <form action="{{ route('logbooks.update', $logbook) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('logbooks._form', ['logbook' => $logbook])

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('logbooks.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-navy"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
