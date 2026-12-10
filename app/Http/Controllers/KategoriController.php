<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    // Menampilkan kategori utama beserta subkategori
    public function index()
    {
        $kategoris = Kategori::with([
            'children' => function ($query) {
                $query->orderBy('nama');
            }
        ])
        ->whereNull('parent_id')
        ->orderBy('nama')
        ->get();

        return view('kategori.index', compact('kategoris'));
    }

    // Form tambah kategori
    public function create(Request $request)
    {
        $kategoriUtama = Kategori::whereNull('parent_id')
            ->orderBy('nama')
            ->get();

        $parentId = $request->query('parent_id');

        $parent = $parentId
            ? $kategoriUtama->firstWhere('id', (int) $parentId)
            : null;

        return view('kategori.create', compact(
            'kategoriUtama',
            'parent'
        ));
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategoris,nama',

            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('kategoris', 'id')
                    ->whereNull('parent_id'),
            ],
        ]);

        Kategori::create([
            'nama' => $validated['nama'],
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Form edit kategori
    public function edit(Kategori $kategori)
    {
        $kategoriUtama = Kategori::whereNull('parent_id')
            ->where('id', '!=', $kategori->id)
            ->orderBy('nama')
            ->get();

        return view('kategori.edit', compact(
            'kategori',
            'kategoriUtama'
        ));
    }

    // Memperbarui kategori
    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kategoris', 'nama')
                    ->ignore($kategori->id),
            ],

            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('kategoris', 'id')
                    ->whereNull('parent_id'),
                Rule::notIn([$kategori->id]),
            ],
        ]);

        $parentId = $validated['parent_id'] ?? null;

        // Kategori yang mempunyai subkategori harus tetap menjadi kategori utama
        if ($kategori->children()->exists() && $parentId !== null) {
            return back()
                ->withInput()
                ->withErrors([
                    'parent_id' => 'Kategori utama yang memiliki subkategori tidak bisa dijadikan subkategori.',
                ]);
        }

        $kategori->update([
            'nama' => $validated['nama'],
            'parent_id' => $parentId,
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy(Kategori $kategori)
    {
        if ($kategori->produks()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak bisa dihapus karena masih memiliki produk.'
            );
        }

        if ($kategori->children()->exists()) {
            return back()->with(
                'error',
                'Kategori utama tidak bisa dihapus karena masih memiliki subkategori.'
            );
        }

        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}