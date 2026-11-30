@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_context', 'Ringkasan Inventaris & Peminjaman')

@section('content')
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Dashboard</h1>
        <p class="text-muted small mb-0">Ringkasan kondisi inventaris alat laboratorium dan aktivitas peminjaman terkini.</p>
    </div>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="enterprise-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-medium text-muted">Total Jenis Alat</span>
                    <span class="rounded-2 d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; background-color: #F1F5F9; color: #0F172A;">
                        <i class="bi bi-box-seam"></i>
                    </span>
                </div>
                <div class="h3 fw-bold mb-1 tabular-nums">{{ $totalJenisAlat }}</div>
                <div class="small text-muted tabular-nums">{{ $totalKategori }} kategori &middot; {{ $totalStokKeseluruhan }} total unit</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="enterprise-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-medium text-muted">Unit Tersedia</span>
                    <span class="rounded-2 d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; background-color: #ECFDF5; color: #166534;">
                        <i class="bi bi-check2-circle"></i>
                    </span>
                </div>
                <div class="h3 fw-bold mb-1 tabular-nums">{{ $totalStokTersedia }}</div>
                <div class="small text-muted tabular-nums">Siap dipinjam dari {{ $totalStokKeseluruhan }} unit</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="enterprise-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-medium text-muted">Sedang Dipinjam</span>
                    <span class="rounded-2 d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; background-color: #FEF3C7; color: #92400E;">
                        <i class="bi bi-clock-history"></i>
                    </span>
                </div>
                <div class="h3 fw-bold mb-1 tabular-nums">{{ $totalSedangDipinjam }}</div>
                <div class="small text-muted tabular-nums">{{ $transaksiAktif }} transaksi aktif berjalan</div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="enterprise-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-medium text-muted">Selesai / Rusak Ringan</span>
                    <span class="rounded-2 d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; background-color: #F1F5F9; color: #475569;">
                        <i class="bi bi-clipboard-check"></i>
                    </span>
                </div>
                <div class="h3 fw-bold mb-1 tabular-nums">{{ $transaksiSelesai }}</div>
                <div class="small text-muted tabular-nums">Transaksi selesai &middot; {{ $alatRusakRingan }} alat rusak ringan</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Transaksi Peminjaman Terbaru -->
        <div class="col-12 col-xl-8">
            <div class="enterprise-card overflow-hidden h-100">
                <div class="px-3 py-3 border-bottom d-flex align-items-center justify-content-between" style="border-color: #E2E8F0 !important;">
                    <div>
                        <h2 class="h6 fw-bold mb-0">Transaksi Peminjaman Terbaru</h2>
                        <div class="small text-muted">Daftar peminjaman aktif dan riwayat pengembalian terbaru.</div>
                    </div>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm">
                        Lihat Semua
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-enterprise">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th class="text-end">Jumlah</th>
                                <th>Tgl Pinjam</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peminjamanTerbaru as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $item->nama_peminjam }}</div>
                                        <div class="small text-muted tabular-nums">{{ $item->nim_peminjam }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $item->alat->nama_alat }}</div>
                                        <div class="small text-muted">{{ $item->alat->kode_alat }}</div>
                                    </td>
                                    <td class="text-end fw-semibold tabular-nums">{{ $item->jumlah_pinjam }}</td>
                                    <td class="tabular-nums text-muted">{{ $item->tgl_pinjam->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($item->status === 'Dipinjam')
                                            <span class="badge-soft badge-soft-warning">Dipinjam</span>
                                        @else
                                            <span class="badge-soft badge-soft-success">Dikembalikan</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($item->status === 'Dipinjam')
                                            <form method="POST" action="{{ route('peminjaman.kembalikan', $item) }}" class="d-inline" onsubmit="return confirm('Konfirmasi pengembalian alat {{ $item->alat->nama_alat }} ({{ $item->jumlah_pinjam }} unit)?');">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                                    Kembalikan
                                                </button>
                                            </form>
                                        @else
                                            <span class="small text-muted tabular-nums">
                                                {{ $item->tgl_kembali?->format('d/m/Y') ?? '-' }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Belum ada data peminjaman tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Ringkasan Ketersediaan Alat -->
        <div class="col-12 col-xl-4">
            <div class="enterprise-card overflow-hidden h-100">
                <div class="px-3 py-3 border-bottom d-flex align-items-center justify-content-between" style="border-color: #E2E8F0 !important;">
                    <div>
                        <h2 class="h6 fw-bold mb-0">Status Stok Alat</h2>
                        <div class="small text-muted">Alat dengan stok tersedia paling sedikit.</div>
                    </div>
                    <a href="{{ route('alat.index') }}" class="btn btn-outline-secondary btn-sm">
                        Kelola
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-enterprise">
                        <thead>
                            <tr>
                                <th>Alat</th>
                                <th class="text-end">Tersedia</th>
                                <th>Kondisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ringkasanAlat as $alat)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $alat->nama_alat }}</div>
                                        <div class="small text-muted">{{ $alat->kode_alat }}</div>
                                    </td>
                                    <td class="text-end tabular-nums">
                                        <span class="fw-semibold">{{ $alat->stok_tersedia }}</span>
                                        <span class="text-muted">/ {{ $alat->stok_total }}</span>
                                    </td>
                                    <td>
                                        @if ($alat->kondisi === 'Baik')
                                            <span class="badge-soft badge-soft-success">Baik</span>
                                        @else
                                            <span class="badge-soft badge-soft-danger">Rusak Ringan</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        Belum ada data alat laboratorium.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
