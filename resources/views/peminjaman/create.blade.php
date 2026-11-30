@extends('layouts.app')

@section('title', 'Catat Peminjaman')
@section('page_context', 'Peminjaman / Tambah Transaksi')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Catat Peminjaman Alat</h1>
            <p class="text-muted small mb-0">Hanya alat dengan kondisi Baik dan stok tersedia lebih dari 0 yang dapat dipinjam.</p>
        </div>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="enterprise-card p-4" style="max-width: 720px;">
        @if ($alats->isEmpty())
            <div class="alert alert-warning border mb-4 small" style="background-color: #FEF3C7; border-color: #FDE68A; color: #92400E;">
                Saat ini tidak ada alat dengan kondisi <strong>Baik</strong> dan stok tersedia yang dapat dipinjam.
            </div>
        @endif

        <form method="POST" action="{{ route('peminjaman.store') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="alat_id" class="form-label">Pilih Alat Laboratorium <span class="text-danger">*</span></label>
                <select
                    id="alat_id"
                    name="alat_id"
                    class="form-select @error('alat_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Pilih Alat Tersedia --</option>
                    @foreach ($alats as $alat)
                        <option
                            value="{{ $alat->id }}"
                            data-stok="{{ $alat->stok_tersedia }}"
                            @selected((string) old('alat_id') === (string) $alat->id)
                        >
                            {{ $alat->kode_alat }} — {{ $alat->nama_alat }} ({{ $alat->kategori->nama_kategori }} | Tersedia: {{ $alat->stok_tersedia }} unit)
                        </option>
                    @endforeach
                </select>
                @error('alat_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-12 col-md-7">
                    <label for="nama_peminjam" class="form-label">Nama Peminjam <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="nama_peminjam"
                        name="nama_peminjam"
                        value="{{ old('nama_peminjam') }}"
                        class="form-control @error('nama_peminjam') is-invalid @enderror"
                        placeholder="Nama lengkap mahasiswa / praktikan"
                        required
                    >
                    @error('nama_peminjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-5">
                    <label for="nim_peminjam" class="form-label">NIM Peminjam <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="nim_peminjam"
                        name="nim_peminjam"
                        value="{{ old('nim_peminjam') }}"
                        class="form-control @error('nim_peminjam') is-invalid @enderror"
                        placeholder="Contoh: 2204010012"
                        required
                    >
                    @error('nim_peminjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label for="jumlah_pinjam" class="form-label">Jumlah Pinjam <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        id="jumlah_pinjam"
                        name="jumlah_pinjam"
                        min="1"
                        value="{{ old('jumlah_pinjam', 1) }}"
                        class="form-control @error('jumlah_pinjam') is-invalid @enderror"
                        required
                    >
                    @error('jumlah_pinjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text tabular-nums" id="stokInfo">
                        Pilih alat untuk melihat batas maksimal stok tersedia.
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label for="tgl_pinjam" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                    <input
                        type="date"
                        id="tgl_pinjam"
                        name="tgl_pinjam"
                        value="{{ old('tgl_pinjam', now()->toDateString()) }}"
                        class="form-control @error('tgl_pinjam') is-invalid @enderror"
                        required
                    >
                    @error('tgl_pinjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-2 border-top" style="border-color: #F1F5F9 !important;">
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary" @disabled($alats->isEmpty())>Simpan Peminjaman</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alatSelect = document.getElementById('alat_id');
        const jumlahInput = document.getElementById('jumlah_pinjam');
        const stokInfo = document.getElementById('stokInfo');

        function updateStokInfo() {
            const selected = alatSelect.options[alatSelect.selectedIndex];
            const stok = selected ? selected.getAttribute('data-stok') : null;

            if (stok) {
                jumlahInput.max = stok;
                stokInfo.textContent = 'Maksimal peminjaman untuk alat ini: ' + stok + ' unit.';
            } else {
                jumlahInput.removeAttribute('max');
                stokInfo.textContent = 'Pilih alat untuk melihat batas maksimal stok tersedia.';
            }
        }

        alatSelect.addEventListener('change', updateStokInfo);
        updateStokInfo();
    });
</script>
@endpush
