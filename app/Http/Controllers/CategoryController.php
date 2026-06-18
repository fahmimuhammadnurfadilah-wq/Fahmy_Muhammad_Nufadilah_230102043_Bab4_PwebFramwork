<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // 1. GET /categories (Tampilkan Semua Data & Pencarian)
    public function index(Request $request): View
    {
        $search = $request->input('search', '');

        // Mengambil kategori sekalian menghitung jumlah produk aktif di dalamnya
        $categories = Category::withCount(['products' => function($query) {
                $query->where('status', 'active');
            }])
            ->when($search, fn($q) => $q->where('name', 'LIKE', "%{$search}%"))
            ->orderBy('name', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search'));
    }

    // 2. GET /categories/create (Tampilkan Form Tambah)
    public function create(): View
    {
        return view('categories.create');
    }

    // 3. POST /categories (Simpan Data Baru + Validasi Unik)
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:100|unique:categories,name',
            'slug' => 'required|string|unique:categories,slug',
            'description' => 'nullable|string|max:500',
            'is_active' => 'required|boolean',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
            'slug.unique' => 'Slug sudah digunakan, silakan ganti nama kategori.',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', "Kategori \"{$validated['name']}\" berhasil ditambahkan!");
    }

    // 4. GET /categories/{category} (Detail - Dialihkan ke Indeks)
    public function show(Category $category): RedirectResponse
    {
        return redirect()->route('categories.index');
    }

    // 5. GET /categories/{category}/edit (Tampilkan Form Edit)
    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    // 6. PUT /categories/{category} (Update Data + Pengecualian Validasi Unik)
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:100|unique:categories,name,' . $category->id,
            'slug' => 'required|string|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string|max:500',
            'is_active' => 'required|boolean',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
            'slug.unique' => 'Slug sudah digunakan.',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil diperbarui!");
    }

    // 7. DELETE /categories/{category} (Hapus dengan Proteksi Constraint Produk Aktif)
    public function destroy(Category $category): RedirectResponse
    {
        // Hitung produk aktif yang terikat ke kategori ini
        $activeProductsCount = $category->products()->where('status', 'active')->count();

        if ($activeProductsCount > 0) {
            return redirect()->route('categories.index')
                ->with('error', "Kategori \"{$category->name}\" tidak dapat dihapus karena masih memiliki {$activeProductsCount} produk aktif!");
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil dihapus.");
    }
}
