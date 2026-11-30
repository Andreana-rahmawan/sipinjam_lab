@extends('layouts.app')

@section('title', 'Kategori Alat')
@section('page_context', 'Master Data / Kategori Alat')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Kategori Alat</h1>
            <p class="text-muted small mb-0">Kelompokkan peralatan laboratorium agar pengelolaan inventaris lebih terstruktur.</p>
        </div>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Kategori</span>
        </a>
    </div>

    <div class="enterprise-card overflow-hidden">
        <div class="p-3 border-bottom d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2" style="border-color: #E2E8F0 !important;">
            <form method="GET" action="{{ route('kategori.index') }}" class="d-flex gap-2 w-100" style="max-width: 380px;">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    class="form-control form-control-sm"
                    placeholder="Cari nama atau deskripsi kategori..."
                >
                <button type="submit" class="btn btn-outline-secondary btn-sm px-3">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                @endif
            </form>

            <div class="small text-muted tabular-nums">
                Total: <span class="fw-semibold text-dark">{{ $kategoris->total() }}</span> kategori
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-enterprise">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Jumlah Alat</th>
                        <th class="text-end" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $index => $kategori)
                        <tr>
                            <td class="text-muted tabular-nums">{{ $kategoris->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $kategori->nama_kategori }}</td>
                            <td class="text-secondary">{{ $kategori->deskripsi ?: '—' }}</td>
                            <td class="text-end tabular-nums">
                                <span class="badge-soft badge-soft-slate">{{ $kategori->alats_count }} jenis</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('kategori.destroy', $kategori) }}" class="d-inline" onsubmit="return confirm('Hapus kategori {{ $kategori->nama_kategori }}?');">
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
                            <td colspan="5" class="text-center py-5 text-muted">
                                Data kategori alat tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kategoris->hasPages())
            <div class="px-3 py-3 border-top" style="border-color: #E2E8F0 !important;">
                {{ $kategoris->links() }}
            </div>
        @endif
    </div>
@endsection
