<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class CommentController extends Controller
{
    // Tampilkan semua komentar (Pending di paling atas)
    public function index()
    {
        $comments = Comment::with('blog')->orderByRaw("FIELD(status, 'pending', 'approved') ASC")->latest()->get();
        return view('admin.comments.index', compact('comments'));
    }

    // Approve Komentar
    public function approve($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->update(['status' => 'approved']);

        ActivityLog::record('Approve Comment', 'Menyetujui komentar ID: ' . $id);

        return redirect()->back()->with('success', 'Komentar berhasil disetujui dan kini tampil di website.');
    }

    // Hapus Komentar
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        ActivityLog::record('Delete Comment', 'Menghapus komentar ID: ' . $id);

        return redirect()->back()->with('success', 'Komentar berhasil dihapus.');
    }
}
