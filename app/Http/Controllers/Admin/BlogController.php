<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\ActivityLog;

class BlogController extends Controller
{
    // Tampilkan daftar blog
    public function index()
    {
        $blogs = Blog::with(['category', 'user'])->latest()->get();
        return view('admin.blogs.index', compact('blogs'));
    }

    // Form tambah blog
    public function create()
    {
        $categories = Category::all();
        return view('admin.blogs.create', compact('categories'));
    }

    // Simpan blog baru
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|max:150',
            'category_id' => 'required|exists:categories,id',
            'content'     => 'required',
            'thumbnail'   => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload Gambar Thumbnail
        $imagePath = $request->file('thumbnail')->store('blogs', 'public');

        Blog::create([
            'title'       => $request->title,
            'content'     => $request->content,
            'thumbnail'   => $imagePath,
            'category_id' => $request->category_id,
            'user_id'     => Auth::id(), // Mengambil ID admin yang sedang login
        ]);

        ActivityLog::record('Create Blog', 'Menulis artikel: ' . $request->title);

        return redirect()->route('admin.blogs.index')->with('success', 'Artikel berhasil diterbitkan!');
    }

    // Form edit blog
    public function edit(Blog $blog)
    {
        $categories = Category::all();
        return view('admin.blogs.edit', compact('blog', 'categories'));
    }

    // Update blog
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'       => 'required|max:150',
            'category_id' => 'required|exists:categories,id',
            'content'     => 'required',
            'thumbnail'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            // Hapus gambar lama
            if ($blog->thumbnail) {
                Storage::disk('public')->delete($blog->thumbnail);
            }
            $imagePath = $request->file('thumbnail')->store('blogs', 'public');
        } else {
            $imagePath = $blog->thumbnail;
        }

        $blog->update([
            'title'       => $request->title,
            'content'     => $request->content,
            'thumbnail'   => $imagePath,
            'category_id' => $request->category_id,
        ]);

        ActivityLog::record('Update Blog', 'Mengedit artikel: ' . $blog->title);

        return redirect()->route('admin.blogs.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    // Hapus blog
    public function destroy(Blog $blog)
    {
        if ($blog->thumbnail) {
            Storage::disk('public')->delete($blog->thumbnail);
        }
        $blog->delete();

        ActivityLog::record('Delete Blog', 'Menghapus artikel: ' . $blog->title);
        return redirect()->route('admin.blogs.index')->with('success', 'Artikel berhasil dihapus!');
    }
}
