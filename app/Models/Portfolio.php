<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'link',
        'category_id',
        'meta_title',       // Update SEO
        'meta_description'  // Update SEO
    ];

    // Relasi ke Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke Likes
    public function likes()
    {
        return $this->hasMany(PortfolioLike::class);
    }

    // Helper: Cek apakah IP tertentu sudah like project ini?
    public function isLikedBy($ip)
    {
        return $this->likes()->where('ip_address', $ip)->exists();
    }
}
