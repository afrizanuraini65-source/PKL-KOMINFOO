@extends('layouts.app')

@section('title', 'Tambah Kegiatan')
@section('page-title', 'Tambah Kegiatan Logbook')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('logbooks.index') }}" class="text-decoration-none small">
                <i class="bi bi-arrow-left"></i> Kembali ke Logbook
            </a>
            <div class="card mt-2">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4" style="color:var(--navy)">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Kegiatan Baru
                    </h5>

                    <form action="{{ route('logbooks.store') }}" method="POST">
                        @csrf
                        @include('logbooks._form')

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('logbooks.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-navy"><i class="bi bi-save me-1"></i> Simpan Kegiatan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
