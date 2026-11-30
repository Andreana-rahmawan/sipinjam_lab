<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\KategoriAlat;
use App\Models\Peminjaman;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the laboratory inventory and borrowing dashboard.
     */
    public function index(): View
    {
        $totalKategori = KategoriAlat::query()->count();
        $totalJenisAlat = Alat::query()->count();
        $totalStokKeseluruhan = (int) Alat::query()->sum('stok_total');
        $totalStokTersedia = (int) Alat::query()->sum('stok_tersedia');
        $totalSedangDipinjam = (int) Peminjaman::query()
            ->where('status', 'Dipinjam')
            ->sum('jumlah_pinjam');
        $transaksiAktif = Peminjaman::query()
            ->where('status', 'Dipinjam')
            ->count();
        $transaksiSelesai = Peminjaman::query()
            ->where('status', 'Dikembalikan')
            ->count();
        $alatRusakRingan = Alat::query()
            ->where('kondisi', 'Rusak Ringan')
            ->count();

        $peminjamanTerbaru = Peminjaman::query()
            ->with(['alat.kategori', 'user'])
            ->orderByRaw("CASE WHEN status = 'Dipinjam' THEN 0 ELSE 1 END")
            ->latest('tgl_pinjam')
            ->latest('id')
            ->limit(6)
            ->get();

        $ringkasanAlat = Alat::query()
            ->with('kategori')
            ->orderBy('stok_tersedia')
            ->orderBy('nama_alat')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalKategori',
            'totalJenisAlat',
            'totalStokKeseluruhan',
            'totalStokTersedia',
            'totalSedangDipinjam',
            'transaksiAktif',
            'transaksiSelesai',
            'alatRusakRingan',
            'peminjamanTerbaru',
            'ringkasanAlat'
        ));
    }
}
