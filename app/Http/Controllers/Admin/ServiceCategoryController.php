<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceCategoryController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::withCount('vehicles')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:service_categories,name',
            'type' => 'required|in:car,bus',
            'description' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori tersebut sudah ada.',
            'type.required' => 'Tipe layanan wajib dipilih.',
        ]);

        ServiceCategory::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori layanan baru berhasil ditambahkan.');
    }

    public function edit(ServiceCategory $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, ServiceCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:service_categories,name,' . $category->id,
            'type' => 'required|in:car,bus',
            'description' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori tersebut sudah ada.',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori layanan berhasil diperbarui.');
    }

    public function destroy(ServiceCategory $category)
    {
        // Cegah penghapusan jika kategori masih dipakai oleh armada aktif
        if ($category->vehicles()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki unit armada terdaftar.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori layanan berhasil dihapus.');
    }
}