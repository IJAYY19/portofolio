<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ActivityLog;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::with('category')->latest()->get();
        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.portfolios.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|max:100',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required',
            'image'       => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'link'        => 'nullable|url'
        ]);

        $imagePath = $request->file('image')->store('portfolios', 'public');

        Portfolio::create([
            'title'       => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image'       => $imagePath,
            'link'        => $request->link,
            // Simpan SEO
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
        ]);

        // --- CATAT LOG CREATE ---
        ActivityLog::record('Create Portfolio', 'Menambahkan project baru: ' . $request->title);
        // ------------------------

        return redirect()->route('admin.portfolios.index')->with('success', 'Project berhasil ditambahkan!');
    }

    public function edit(Portfolio $portfolio)
    {
        $categories = Category::all();
        return view('admin.portfolios.edit', compact('portfolio', 'categories'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $request->validate([
            'title'       => 'required|max:100',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'link'        => 'nullable|url'
        ]);

        if ($request->hasFile('image')) {
            if ($portfolio->image) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $imagePath = $request->file('image')->store('portfolios', 'public');
        } else {
            $imagePath = $portfolio->image;
        }

        $portfolio->update([
            'title'       => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image'       => $imagePath,
            'link'        => $request->link,
            // Update SEO
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
        ]);

        // --- CATAT LOG UPDATE ---
        ActivityLog::record('Update Portfolio', 'Mengedit project: ' . $request->title);
        // ------------------------

        return redirect()->route('admin.portfolios.index')->with('success', 'Project berhasil diperbarui!');
    }

    public function destroy(Portfolio $portfolio)
    {
        // Simpan judul dulu untuk log sebelum data dihapus
        $judulProject = $portfolio->title;

        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }
        $portfolio->delete();

        // --- CATAT LOG DELETE ---
        ActivityLog::record('Delete Portfolio', 'Menghapus project: ' . $judulProject);
        // ------------------------

        return redirect()->route('admin.portfolios.index')->with('success', 'Project berhasil dihapus!');
    }
}
