<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\KategoriAlat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AlatController extends Controller
{
    /**
     * Display a listing of laboratory tools.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kategoriId = $request->integer('kategori_id') ?: null;
        $kondisi = $request->string('kondisi')->trim()->toString();

        $alats = Alat::query()
            ->with('kategori')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('kode_alat', 'like', "%{$search}%")
                        ->orWhere('nama_alat', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId !== null, function ($query) use ($kategoriId): void {
                $query->where('kategori_id', $kategoriId);
            })
            ->when(in_array($kondisi, ['Baik', 'Rusak Ringan'], true), function ($query) use ($kondisi): void {
                $query->where('kondisi', $kondisi);
            })
            ->orderBy('kode_alat')
            ->paginate(10)
            ->withQueryString();

        $kategoris = KategoriAlat::query()
            ->orderBy('nama_kategori')
            ->get();

        return view('alat.index', compact('alats', 'kategoris', 'search', 'kategoriId', 'kondisi'));
    }

    /**
     * Show the form for creating a new tool.
     */
    public function create(): View
    {
        $kategoris = KategoriAlat::query()
            ->orderBy('nama_kategori')
            ->get();

        return view('alat.create', compact('kategoris'));
    }

    /**
     * Store a newly created tool in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_alats,id'],
            'kode_alat' => ['required', 'string', 'max:50', 'unique:alats,kode_alat'],
            'nama_alat' => ['required', 'string', 'max:150'],
            'stok_total' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', Rule::in(['Baik', 'Rusak Ringan'])],
        ], [
            'kategori_id.required' => 'Kategori alat wajib dipilih.',
            'kategori_id.exists' => 'Kategori alat yang dipilih tidak valid.',
            'kode_alat.required' => 'Kode alat wajib diisi.',
            'kode_alat.max' => 'Kode alat maksimal 50 karakter.',
            'kode_alat.unique' => 'Kode alat tersebut sudah digunakan.',
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'nama_alat.max' => 'Nama alat maksimal 150 karakter.',
            'stok_total.required' => 'Stok total wajib diisi.',
            'stok_total.integer' => 'Stok total harus berupa angka bulat.',
            'stok_total.min' => 'Stok total minimal 1 unit.',
            'kondisi.required' => 'Kondisi alat wajib dipilih.',
            'kondisi.in' => 'Kondisi alat harus Baik atau Rusak Ringan.',
        ]);

        $validated['stok_tersedia'] = $validated['stok_total'];

        Alat::query()->create($validated);

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data alat berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified tool.
     */
    public function edit(Alat $alat): View
    {
        $kategoris = KategoriAlat::query()
            ->orderBy('nama_kategori')
            ->get();

        $sedangDipinjam = $alat->jumlahSedangDipinjam();

        return view('alat.edit', compact('alat', 'kategoris', 'sedangDipinjam'));
    }

    /**
     * Update the specified tool in storage.
     */
    public function update(Request $request, Alat $alat): RedirectResponse
    {
        $sedangDipinjam = $alat->jumlahSedangDipinjam();

        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_alats,id'],
            'kode_alat' => [
                'required',
                'string',
                'max:50',
                Rule::unique('alats', 'kode_alat')->ignore($alat->id),
            ],
            'nama_alat' => ['required', 'string', 'max:150'],
            'stok_total' => ['required', 'integer', 'min:' . $sedangDipinjam],
            'kondisi' => ['required', Rule::in(['Baik', 'Rusak Ringan'])],
        ], [
            'kategori_id.required' => 'Kategori alat wajib dipilih.',
            'kategori_id.exists' => 'Kategori alat yang dipilih tidak valid.',
            'kode_alat.required' => 'Kode alat wajib diisi.',
            'kode_alat.max' => 'Kode alat maksimal 50 karakter.',
            'kode_alat.unique' => 'Kode alat tersebut sudah digunakan.',
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'nama_alat.max' => 'Nama alat maksimal 150 karakter.',
            'stok_total.required' => 'Stok total wajib diisi.',
            'stok_total.integer' => 'Stok total harus berupa angka bulat.',
            'stok_total.min' => $sedangDipinjam > 0
                ? "Stok total tidak boleh lebih kecil dari jumlah barang yang sedang dipinjam ({$sedangDipinjam} unit)."
                : 'Stok total tidak boleh bernilai negatif.',
            'kondisi.required' => 'Kondisi alat wajib dipilih.',
            'kondisi.in' => 'Kondisi alat harus Baik atau Rusak Ringan.',
        ]);

        DB::transaction(function () use ($alat, $validated): void {
            $lockedAlat = Alat::query()->lockForUpdate()->findOrFail($alat->id);
            $dipinjamSaatIni = $lockedAlat->jumlahSedangDipinjam();

            if ($validated['stok_total'] < $dipinjamSaatIni) {
                throw ValidationException::withMessages([
                    'stok_total' => "Stok total tidak boleh lebih kecil dari jumlah barang yang sedang dipinjam ({$dipinjamSaatIni} unit).",
                ]);
            }

            $lockedAlat->update([
                'kategori_id' => $validated['kategori_id'],
                'kode_alat' => $validated['kode_alat'],
                'nama_alat' => $validated['nama_alat'],
                'stok_total' => $validated['stok_total'],
                'stok_tersedia' => $validated['stok_total'] - $dipinjamSaatIni,
                'kondisi' => $validated['kondisi'],
            ]);
        });

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    /**
     * Remove the specified tool from storage.
     */
    public function destroy(Alat $alat): RedirectResponse
    {
        if ($alat->peminjamans()->exists()) {
            return redirect()
                ->route('alat.index')
                ->with('error', 'Data alat tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
        }

        $alat->delete();

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data alat berhasil dihapus.');
    }
}
