<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // BAGIAN PORTOFOLIO (Sudah di-uncomment / diaktifkan lagi)
        Schema::table('portfolios', function (Blueprint $table) {
            $table->string('meta_title')->nullable()->after('link');
            $table->text('meta_description')->nullable()->after('meta_title');
        });

        // BAGIAN BLOG (Tetap gunakan category_id)
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('meta_title')->nullable()->after('category_id');
            $table->text('meta_description')->nullable()->after('meta_title');
        });
    }

    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'meta_description']);
        });
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'meta_description']);
        });
    }
};
