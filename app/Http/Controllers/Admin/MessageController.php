<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class MessageController extends Controller
{
    // Lihat semua pesan
    public function index()
    {
        // 1. LOGIKA UTAMA: Tandai semua pesan yang belum dibaca menjadi "Sudah Dibaca".
        //    Ini yang membuat badge merah di sidebar hilang.
        Message::where('is_read', false)->update(['is_read' => true]);

        // 2. Ambil semua data pesan untuk ditampilkan di tabel
        $messages = Message::latest()->get();

        return view('admin.messages.index', compact('messages'));
    }

    // Hapus pesan
    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        ActivityLog::record('Delete Message', 'Menghapus pesan dari ID: ' . $id);

        return redirect()->route('admin.messages.index')->with('success', 'Pesan berhasil dihapus!');
    }
}
