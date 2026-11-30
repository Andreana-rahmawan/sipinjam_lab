@extends('layouts.app')

@section('title', 'Data Alat')
@section('page_context', 'Master Data / Data Alat')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Data Alat Laboratorium</h1>
            <p class="text-muted small mb-0">Kelola daftar inventaris, stok total, ketersediaan, dan kondisi perangkat.</p>
        </div>
        <a href="{{ route('alat.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Alat</span>
        </a>
    </div>

    <div class="enterprise-card overflow-hidden">
        <div class="p-3 border-bottom" style="border-color: #E2E8F0 !important;">
            <form method="GET" action="{{ route('alat.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        class="form-control form-control-sm"
                        placeholder="Cari kode atau nama alat..."
                    >
                </div>
                <div class="col-6 col-md-3">
                    <select name="kategori_id" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}" @selected($kategoriId === $kat->id)>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="kondisi" class="form-select form-select-sm">
                        <option value="">Semua Kondisi</option>
                        <option value="Baik" @selected($kondisi === 'Baik')>Baik</option>
                        <option value="Rusak Ringan" @selected($kondisi === 'Rusak Ringan')>Rusak Ringan</option>
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2 justify-content-md-end">
                    <button type="submit" class="btn btn-outline-secondary btn-sm px-3">Filter</button>
                    @if ($search !== '' || $kategoriId !== null || $kondisi !== '')
                        <a href="{{ route('alat.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-enterprise">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th class="text-end">Stok Total</th>
                        <th class="text-end">Tersedia</th>
                        <th>Kondisi</th>
                        <th class="text-end" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($alats as $alat)
                        <tr>
                            <td><span class="code-pill">{{ $alat->kode_alat }}</span></td>
                            <td class="fw-semibold">{{ $alat->nama_alat }}</td>
                            <td class="text-secondary">{{ $alat->kategori->nama_kategori }}</td>
                            <td class="text-end tabular-nums">{{ $alat->stok_total }}</td>
                            <td class="text-end tabular-nums fw-semibold">
                                {{ $alat->stok_tersedia }}
                            </td>
                            <td>
                                @if ($alat->kondisi === 'Baik')
                                    <span class="badge-soft badge-soft-success">Baik</span>
                                @else
                                    <span class="badge-soft badge-soft-danger">Rusak Ringan</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('alat.edit', $alat) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('alat.destroy', $alat) }}" class="d-inline" onsubmit="return confirm('Hapus alat {{ $alat->nama_alat }} ({{ $alat->kode_alat }})?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Data alat laboratorium tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($alats->hasPages())
            <div class="px-3 py-3 border-top" style="border-color: #E2E8F0 !important;">
                {{ $alats->links() }}
            </div>
        @endif
    </div>
@endsection
