<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portfolio;
use App\Models\Blog;
use App\Models\Message;
use App\Models\Setting;
use App\Models\PortfolioLike;
use App\Models\Skill;
use App\Models\Comment;
use App\Models\Visitor;
use Carbon\Carbon;
use App\Models\ActivityLog;

class HomeController extends Controller
{
    // Halaman Utama (Landing Page)
    public function index()
    {
        // 1. LOGIKA TRACKING VISITOR
        $ip = request()->ip();
        $today = Carbon::today()->toDateString();

        Visitor::firstOrCreate([
            'ip_address' => $ip,
            'visit_date' => $today
        ]);

        // 2. AMBIL DATA KONTEN
        // Tambahkan ->withCount('likes')
        $portfolios = Portfolio::with('category')->withCount('likes')->latest()->take(6)->get();
        $blogs = Blog::with('category')->latest()->get();

        // 3. Status Ketersediaan
        $setting = Setting::where('key', 'is_available')->first();
        $isAvailable = $setting ? $setting->value == '1' : false;

        // 4. Ambil Skill
        $skills = Skill::all();

        // 5. DATA WA
        $waNumberSetting = Setting::where('key', 'wa_number')->first();
        $waNumber = $waNumberSetting ? $waNumberSetting->value : '6281234567890';

        $waMessageSetting = Setting::where('key', 'wa_message')->first();
        $waMessage = $waMessageSetting ? $waMessageSetting->value : 'Halo, saya ingin diskusi project.';

        // ==========================================
        // 6. DATA HERO SECTION (BARU - TAMBAHKAN INI)
        // ==========================================
        $heroTitle = Setting::where('key', 'hero_title')->value('value') ?? "I'M SARITA";
        $heroSubtitle = Setting::where('key', 'hero_subtitle')->value('value') ?? "Graphic Designer";
        $heroDesc = Setting::where('key', 'hero_desc')->value('value') ?? "Deskripsi default...";
        $heroImage = Setting::where('key', 'hero_image')->value('value');

        return view('home', compact(
            'portfolios',
            'blogs',
            'isAvailable',
            'skills',
            'waNumber',
            'waMessage',
            // Kirim Variable Hero ke View Home
            'heroTitle',
            'heroSubtitle',
            'heroDesc',
            'heroImage'
        ));
    }

    // Halaman Detail Project
    public function showProject($id)
    {
        $portfolio = Portfolio::with('category')->findOrFail($id);
        return view('front.project_detail', compact('portfolio'));
    }

    // Halaman Detail Blog
    public function showBlog($id)
    {
        $blog = Blog::with(['category', 'user'])->findOrFail($id);
        return view('front.blog_detail', compact('blog'));
    }

    // Proses Kirim Pesan (Contact Form)
    public function storeMessage(Request $request)
    {
        $request->validate([
            'sender_name'  => 'required|max:100',
            'sender_email' => 'required|email|max:100',
            'message_body' => 'required',
        ]);

        Message::create([
            'sender_name'  => $request->sender_name,
            'sender_email' => $request->sender_email,
            'message_body' => $request->message_body
        ]);

        ActivityLog::record('Public: New Message', 'Pengunjung mengirim pesan dari: ' . $request->sender_email);

        return redirect()->route('home', '#contact')->with('success', 'Pesan Anda berhasil dikirim!');
    }

    // Fitur Like Project (AJAX)
    public function toggleLike($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $ip = request()->ip();
        $userAgent = request()->header('User-Agent');

        $existingLike = PortfolioLike::where('portfolio_id', $id)->where('ip_address', $ip)->first();

        if ($existingLike) {
            $existingLike->delete();
            $status = 'unliked';
        } else {
            PortfolioLike::create([
                'portfolio_id' => $id,
                'ip_address' => $ip,
                'user_agent' => $userAgent
            ]);
            $status = 'liked';
        }

        ActivityLog::record('Public: Like', 'Pengunjung menyukai Project ID: ' . $id);

        $totalLikes = $portfolio->likes()->count();

        return response()->json([
            'status' => $status,
            'total_likes' => $totalLikes
        ]);
    }

    // Fitur Komentar Blog
    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:50',
            'content' => 'required|max:500'
        ]);

        Comment::create([
            'blog_id' => $id,
            'name' => $request->name,
            'content' => $request->content,
            'status' => 'pending'
        ]);

        ActivityLog::record('Public: New Comment', 'Pengunjung berkomentar di Blog ID: ' . $id);

        return redirect()->back()->with('success', 'Komentar terkirim! Akan muncul setelah disetujui Admin.');
    }

    // Fitur Live Search (AJAX)
    public function search(Request $request)
    {
        $query = $request->get('query');

        if (!$query || strlen($query) < 1) {
            return response()->json(['projects' => [], 'blogs' => []]);
        }

        $projects = Portfolio::with('category')
            ->where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->take(3)
            ->get();

        $blogs = Blog::with('category')
            ->where('title', 'like', "%{$query}%")
            ->take(3)
            ->get();

        return response()->json([
            'projects' => $projects,
            'blogs' => $blogs
        ]);
    }
}
