<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Portfolio;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Message;
use App\Models\Setting;
use App\Models\Visitor;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Utama
        $totalProjects = Portfolio::count();
        $totalBlogs = Blog::count();
        $totalCategories = Category::count();
        $totalMessages = Message::count();

        // 2. Status Ketersediaan
        $setting = Setting::firstOrCreate(['key' => 'is_available'], ['value' => '1']);
        $isAvailable = $setting->value == '1';

        // 3. Project Terpopuler
        $popularProjects = Portfolio::withCount('likes')
            ->orderBy('likes_count', 'desc')
            ->take(5)
            ->get();

        // 4. DATA GRAFIK PENGUNJUNG
        $startDate = Carbon::now()->subDays(6);

        $visitorsData = Visitor::select(DB::raw('DATE(visit_date) as date'), DB::raw('count(*) as count'))
            ->where('visit_date', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $chartLabels = [];
        $chartValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $displayDate = Carbon::now()->subDays($i)->format('d M');

            $visitor = $visitorsData->firstWhere('date', $date);

            $chartLabels[] = $displayDate;
            $chartValues[] = $visitor ? $visitor->count : 0;
        }

        // 5. DATA WHATSAPP
        $settingWaNumber = Setting::where('key', 'wa_number')->first();
        $waNumber = $settingWaNumber ? $settingWaNumber->value : '';

        $settingWaMessage = Setting::where('key', 'wa_message')->first();
        $waMessage = $settingWaMessage ? $settingWaMessage->value : '';

        // ==========================================
        // 6. DATA HERO SECTION (BARU - TAMBAHKAN INI)
        // ==========================================
        $heroTitle = Setting::where('key', 'hero_title')->value('value') ?? "I'M ....";
        $heroSubtitle = Setting::where('key', 'hero_subtitle')->value('value') ?? "Web Developer/Designer";
        $heroDesc = Setting::where('key', 'hero_desc')->value('value') ?? "Deskripsi default...";
        $heroImage = Setting::where('key', 'hero_image')->value('value');

        return view('admin.dashboard', compact(
            'totalProjects',
            'totalBlogs',
            'totalCategories',
            'totalMessages',
            'isAvailable',
            'popularProjects',
            'chartLabels',
            'chartValues',
            'waNumber',
            'waMessage',
            // Kirim Variable Hero ke View
            'heroTitle',
            'heroSubtitle',
            'heroDesc',
            'heroImage'
        ));
    }

    // Method update status availability
    public function updateStatus(Request $request)
    {
        $value = $request->has('is_available') ? '1' : '0';
        $statusText = $value == '1' ? 'Available (Open)' : 'Busy (Closed)';

        Setting::where('key', 'is_available')->update(['value' => $value]);

        // --- CATAT LOG STATUS ---
        ActivityLog::record('Update Status', 'Mengubah status kerja menjadi: ' . $statusText);
        // ------------------------

        return redirect()->back()->with('success', 'Status ketersediaan berhasil diperbarui!');
    }

    // Method untuk Update Pengaturan WhatsApp
    public function updateWhatsApp(Request $request)
    {
        $request->validate([
            'wa_number' => 'required',
            'wa_message' => 'required'
        ]);

        // Simpan Nomor WA
        Setting::updateOrCreate(
            ['key' => 'wa_number'],
            ['value' => $request->wa_number]
        );

        // Simpan Pesan Default
        Setting::updateOrCreate(
            ['key' => 'wa_message'],
            ['value' => $request->wa_message]
        );
        ActivityLog::record('Update WhatsApp', 'Mengupdate pengaturan WhatsApp');

        return redirect()->back()->with('success', 'Pengaturan WhatsApp berhasil disimpan!');
    }

    // Method Update Hero Section
    public function updateHero(Request $request)
    {
        $request->validate([
            'hero_title' => 'required',
            'hero_subtitle' => 'required',
            'hero_desc' => 'required',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // 1. Simpan Teks
        Setting::updateOrCreate(['key' => 'hero_title'], ['value' => $request->hero_title]);
        Setting::updateOrCreate(['key' => 'hero_subtitle'], ['value' => $request->hero_subtitle]);
        Setting::updateOrCreate(['key' => 'hero_desc'], ['value' => $request->hero_desc]);

        // 2. Simpan Foto (Jika ada upload baru)
        if ($request->hasFile('hero_image')) {
            $oldImage = Setting::where('key', 'hero_image')->first();
            if ($oldImage && $oldImage->value) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldImage->value);
            }

            $path = $request->file('hero_image')->store('hero', 'public');
            Setting::updateOrCreate(['key' => 'hero_image'], ['value' => $path]);
        }

        // --- CATAT LOG HERO ---
        ActivityLog::record('Update Hero', 'Memperbarui tampilan Hero Section halaman depan');
        // ----------------------

        return redirect()->back()->with('success', 'Tampilan Hero Section berhasil diupdate!');
    }
}
