@extends('layouts.app')

@section('title', 'Edit Peserta')
@section('page-title', 'Edit Akun Peserta')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('admin.peserta.index') }}" class="text-decoration-none small">
                <i class="bi bi-arrow-left"></i> Kembali ke Data Peserta
            </a>
            <div class="card mt-2">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4" style="color:var(--navy)">
                        <i class="bi bi-pencil-square me-1"></i> Edit Data Peserta
                    </h5>

                    <form action="{{ route('admin.peserta.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('admin.peserta._form')

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.peserta.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-navy"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
