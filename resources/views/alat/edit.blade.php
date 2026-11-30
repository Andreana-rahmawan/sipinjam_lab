@extends('layouts.app')

@section('title', 'Edit Alat')
@section('page_context', 'Data Alat / Edit')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Edit Data Alat</h1>
            <p class="text-muted small mb-0">Perbarui informasi inventaris untuk <span class="fw-semibold text-dark">{{ $alat->nama_alat }}</span>.</p>
        </div>
        <a href="{{ route('alat.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="enterprise-card p-4" style="max-width: 720px;">
        <form method="POST" action="{{ route('alat.update', $alat) }}" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-12 col-md-4">
                    <label for="kode_alat" class="form-label">Kode Alat <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="kode_alat"
                        name="kode_alat"
                        value="{{ old('kode_alat', $alat->kode_alat) }}"
                        class="form-control @error('kode_alat') is-invalid @enderror"
                        required
                    >
                    @error('kode_alat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-8">
                    <label for="kategori_id" class="form-label">Kategori Alat <span class="text-danger">*</span></label>
                    <select
                        id="kategori_id"
                        name="kategori_id"
                        class="form-select @error('kategori_id') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected((string) old('kategori_id', $alat->kategori_id) === (string) $kategori->id)>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="nama_alat" class="form-label">Nama Alat <span class="text-danger">*</span></label>
                <input
                    type="text"
                    id="nama_alat"
                    name="nama_alat"
                    value="{{ old('nama_alat', $alat->nama_alat) }}"
                    class="form-control @error('nama_alat') is-invalid @enderror"
                    required
                >
                @error('nama_alat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label for="stok_total" class="form-label">Stok Total <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        id="stok_total"
                        name="stok_total"
                        min="{{ $sedangDipinjam }}"
                        value="{{ old('stok_total', $alat->stok_total) }}"
                        class="form-control @error('stok_total') is-invalid @enderror"
                        required
                    >
                    @error('stok_total')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text tabular-nums">
                        Sedang dipinjam: <span class="fw-semibold">{{ $sedangDipinjam }}</span> unit &middot; Tersedia saat ini: <span class="fw-semibold">{{ $alat->stok_tersedia }}</span> unit.
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
                    <select
                        id="kondisi"
                        name="kondisi"
                        class="form-select @error('kondisi') is-invalid @enderror"
                        required
                    >
                        <option value="Baik" @selected(old('kondisi', $alat->kondisi) === 'Baik')>Baik</option>
                        <option value="Rusak Ringan" @selected(old('kondisi', $alat->kondisi) === 'Rusak Ringan')>Rusak Ringan</option>
                    </select>
                    @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-2 border-top" style="border-color: #F1F5F9 !important;">
                <a href="{{ route('alat.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Perbarui Alat</button>
            </div>
        </form>
    </div>
@endsection
