<?php

namespace App\Http\Controllers;

use App\Models\KategoriAlat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriAlatController extends Controller
{
    /**
     * Display a listing of tool categories.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();

        $kategoris = KategoriAlat::query()
            ->withCount('alats')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('nama_kategori', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('kategori.index', compact('kategoris', 'search'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(): View
    {
        return view('kategori.create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_alats,nama_kategori'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori tersebut sudah terdaftar.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);

        KategoriAlat::query()->create($validated);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori alat berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(KategoriAlat $kategori): View
    {
        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, KategoriAlat $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori_alats', 'nama_kategori')->ignore($kategori->id),
            ],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max' => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique' => 'Nama kategori tersebut sudah terdaftar.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);

        $kategori->update($validated);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori alat berhasil diperbarui.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(KategoriAlat $kategori): RedirectResponse
    {
        if ($kategori->alats()->exists()) {
            return redirect()
                ->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data alat.');
        }

        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori alat berhasil dihapus.');
    }
}
