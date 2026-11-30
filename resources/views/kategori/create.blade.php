@extends('layouts.app')

@section('title', 'Tambah Kategori Alat')
@section('page_context', 'Kategori Alat / Tambah')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Tambah Kategori Alat</h1>
            <p class="text-muted small mb-0">Buat kategori baru untuk pengelompokan inventaris laboratorium.</p>
        </div>
        <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="enterprise-card p-4" style="max-width: 640px;">
        <form method="POST" action="{{ route('kategori.store') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="nama_kategori"
                    name="nama_kategori"
                    value="{{ old('nama_kategori') }}"
                    class="form-control @error('nama_kategori') is-invalid @enderror"
                    placeholder="Contoh: Elektronik & Mikrokontroler"
                    required
                >
                @error('nama_kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="3"
                    class="form-control @error('deskripsi') is-invalid @enderror"
                    placeholder="Keterangan singkat cakupan alat pada kategori ini (opsional)"
                >{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2 pt-2 border-top" style="border-color: #F1F5F9 !important;">
                <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Kategori</button>
            </div>
        </form>
    </div>
@endsection
