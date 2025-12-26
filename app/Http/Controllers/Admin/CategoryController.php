<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class CategoryController extends Controller
{
    // Menampilkan daftar kategori
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    // Menampilkan form tambah kategori
    public function create()
    {
        return view('admin.categories.create');
    }

    // Menyimpan kategori baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name|max:50',
        ]);

        Category::create([
            'name' => $request->name
        ]);

        ActivityLog::record('Create Category', 'Menambah kategori: ' . $request->name);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // Update data kategori
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:50|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name
        ]);
        ActivityLog::record('Update Category', 'Mengupdate kategori: ' . $category->name);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    // Hapus kategori
    public function destroy(Category $category)
    {
        $category->delete();
         ActivityLog::record('Delete Category', 'Hapus kategori: ' . $category->name);
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus!');
    }


}
