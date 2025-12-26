<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'thumbnail',
        'user_id',
        'category_id',
        'status',
        'meta_title',       // Update SEO
        'meta_description'  // Update SEO
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke semua komentar (untuk admin)
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Relasi khusus komentar yang SUDAH DIAPPROVE (untuk pengunjung)
    public function approvedComments()
    {
        return $this->hasMany(Comment::class)->where('status', 'approved')->latest();
    }
}
