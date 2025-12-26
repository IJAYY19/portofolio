<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // IZINKAN KOLOM INI DIISI
    protected $fillable = ['name'];

    // Relasi: Satu kategori bisa punya banyak project
    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }

    // Relasi: Satu kategori bisa punya banyak blog
    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }
}
