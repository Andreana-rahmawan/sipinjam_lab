@extends('layouts.app')

@section('title', 'Peminjaman Alat')
@section('page_context', 'Transaksi / Peminjaman & Pengembalian')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Peminjaman Alat</h1>
            <p class="text-muted small mb-0">Catat peminjaman alat oleh mahasiswa/praktikan dan kelola proses pengembalian.</p>
        </div>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            <span>Catat Peminjaman</span>
        </a>
    </div>

    <div class="enterprise-card overflow-hidden">
        <div class="p-3 border-bottom" style="border-color: #E2E8F0 !important;">
            <form method="GET" action="{{ route('peminjaman.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-5">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        class="form-control form-control-sm"
                        placeholder="Cari nama/NIM peminjam, kode, atau nama alat..."
                    >
                </div>
                <div class="col-6 col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="Dipinjam" @selected($status === 'Dipinjam')>Dipinjam</option>
                        <option value="Dikembalikan" @selected($status === 'Dikembalikan')>Dikembalikan</option>
                    </select>
                </div>
                <div class="col-6 col-md-4 d-flex gap-2 justify-content-end">
                    <button type="submit" class="btn btn-outline-secondary btn-sm px-3">Filter</button>
                    @if ($search !== '' || $status !== '')
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-enterprise">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat Laboratorium</th>
                        <th class="text-end">Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjamans as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $item->nama_peminjam }}</div>
                                <div class="small text-muted tabular-nums">NIM: {{ $item->nim_peminjam }}</div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $item->alat->nama_alat }}</div>
                                <div class="small text-muted">
                                    <span class="code-pill">{{ $item->alat->kode_alat }}</span>
                                    <span class="ms-1">{{ $item->alat->kategori->nama_kategori }}</span>
                                </div>
                            </td>
                            <td class="text-end fw-semibold tabular-nums">{{ $item->jumlah_pinjam }} unit</td>
                            <td class="tabular-nums text-secondary">{{ $item->tgl_pinjam->format('d/m/Y') }}</td>
                            <td class="tabular-nums text-secondary">{{ $item->tgl_kembali?->format('d/m/Y') ?? '—' }}</td>
                            <td class="small text-secondary">{{ $item->user->name }}</td>
                            <td>
                                @if ($item->status === 'Dipinjam')
                                    <span class="badge-soft badge-soft-warning">Dipinjam</span>
                                @else
                                    <span class="badge-soft badge-soft-success">Dikembalikan</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($item->status === 'Dipinjam')
                                    <form method="POST" action="{{ route('peminjaman.kembalikan', $item) }}" class="d-inline" onsubmit="return confirm('Konfirmasi pengembalian {{ $item->alat->nama_alat }} sebanyak {{ $item->jumlah_pinjam }} unit?');">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-arrow-return-left"></i> Kembalikan
                                        </button>
                                    </form>
                                @else
                                    <span class="small text-muted">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                Belum ada transaksi peminjaman tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($peminjamans->hasPages())
            <div class="px-3 py-3 border-top" style="border-color: #E2E8F0 !important;">
                {{ $peminjamans->links() }}
            </div>
        @endif
    </div>
@endsection
