<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of borrowing transactions.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $peminjamans = Peminjaman::query()
            ->with(['alat.kategori', 'user'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('nama_peminjam', 'like', "%{$search}%")
                        ->orWhere('nim_peminjam', 'like', "%{$search}%")
                        ->orWhereHas('alat', function ($alatQuery) use ($search): void {
                            $alatQuery->where('nama_alat', 'like', "%{$search}%")
                                ->orWhere('kode_alat', 'like', "%{$search}%");
                        });
                });
            })
            ->when(in_array($status, ['Dipinjam', 'Dikembalikan'], true), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->orderByRaw("CASE WHEN status = 'Dipinjam' THEN 0 ELSE 1 END")
            ->latest('tgl_pinjam')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('peminjaman.index', compact('peminjamans', 'search', 'status'));
    }

    /**
     * Show the form for creating a new borrowing transaction.
     */
    public function create(): View
    {
        $alats = Alat::query()
            ->with('kategori')
            ->tersediaUntukPinjam()
            ->orderBy('nama_alat')
            ->get();

        return view('peminjaman.create', compact('alats'));
    }

    /**
     * Store a newly created borrowing transaction in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alat_id' => ['required', 'exists:alats,id'],
            'nama_peminjam' => ['required', 'string', 'max:150'],
            'nim_peminjam' => ['required', 'string', 'max:30'],
            'jumlah_pinjam' => ['required', 'integer', 'min:1'],
            'tgl_pinjam' => ['required', 'date'],
        ], [
            'alat_id.required' => 'Alat laboratorium wajib dipilih.',
            'alat_id.exists' => 'Alat laboratorium yang dipilih tidak valid.',
            'nama_peminjam.required' => 'Nama peminjam wajib diisi.',
            'nama_peminjam.max' => 'Nama peminjam maksimal 150 karakter.',
            'nim_peminjam.required' => 'NIM peminjam wajib diisi.',
            'nim_peminjam.max' => 'NIM peminjam maksimal 30 karakter.',
            'jumlah_pinjam.required' => 'Jumlah pinjam wajib diisi.',
            'jumlah_pinjam.integer' => 'Jumlah pinjam harus berupa angka bulat.',
            'jumlah_pinjam.min' => 'Jumlah pinjam minimal 1 unit.',
            'tgl_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'tgl_pinjam.date' => 'Format tanggal pinjam tidak valid.',
        ]);

        DB::transaction(function () use ($validated): void {
            $alat = Alat::query()
                ->lockForUpdate()
                ->findOrFail($validated['alat_id']);

            if ($alat->kondisi !== 'Baik') {
                throw ValidationException::withMessages([
                    'alat_id' => 'Alat yang dipilih berstatus Rusak Ringan dan tidak dapat dipinjam.',
                ]);
            }

            if ($alat->stok_tersedia < 1) {
                throw ValidationException::withMessages([
                    'alat_id' => 'Stok tersedia alat yang dipilih sedang kosong.',
                ]);
            }

            if ($validated['jumlah_pinjam'] > $alat->stok_tersedia) {
                throw ValidationException::withMessages([
                    'jumlah_pinjam' => "Jumlah pinjam tidak boleh melebihi stok tersedia ({$alat->stok_tersedia} unit).",
                ]);
            }

            Peminjaman::query()->create([
                'alat_id' => $alat->id,
                'user_id' => Auth::id(),
                'nama_peminjam' => $validated['nama_peminjam'],
                'nim_peminjam' => $validated['nim_peminjam'],
                'jumlah_pinjam' => $validated['jumlah_pinjam'],
                'tgl_pinjam' => $validated['tgl_pinjam'],
                'tgl_kembali' => null,
                'status' => 'Dipinjam',
            ]);

            $alat->decrement('stok_tersedia', $validated['jumlah_pinjam']);
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Peminjaman alat berhasil dicatat dan stok tersedia telah dikurangi.');
    }

    /**
     * Mark a borrowing transaction as returned and restore available stock.
     */
    public function kembalikan(Peminjaman $peminjaman): RedirectResponse
    {
        $berhasil = DB::transaction(function () use ($peminjaman): bool {
            $lockedPeminjaman = Peminjaman::query()
                ->lockForUpdate()
                ->findOrFail($peminjaman->id);

            if ($lockedPeminjaman->status !== 'Dipinjam') {
                return false;
            }

            $alat = Alat::query()
                ->lockForUpdate()
                ->findOrFail($lockedPeminjaman->alat_id);

            $lockedPeminjaman->update([
                'status' => 'Dikembalikan',
                'tgl_kembali' => now()->toDateString(),
            ]);

            $alat->increment('stok_tersedia', $lockedPeminjaman->jumlah_pinjam);

            return true;
        });

        if (! $berhasil) {
            return redirect()
                ->route('peminjaman.index')
                ->with('error', 'Transaksi peminjaman ini sudah berstatus Dikembalikan.');
        }

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Alat berhasil dikembalikan dan stok tersedia telah dipulihkan.');
    }
}
