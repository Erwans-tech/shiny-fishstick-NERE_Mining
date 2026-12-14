<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Film des Jeux miniers sportifs 2026, dans la section Vidéos du site (modifiable depuis l'admin).
return new class extends Migration
{
    private const PATH = 'videos/jms-2026-720p.mp4';

    public function up(): void
    {
        if (! Schema::hasTable('videos') || DB::table('videos')->where('video_path', self::PATH)->exists()) {
            return;
        }

        DB::table('videos')->insert([
            'title' => 'Néré Mining aux Jeux miniers sportifs 2026',
            'title_en' => 'Néré Mining at the 2026 Mining Sports Games',
            'video_path' => self::PATH,
            'poster_path' => 'videos/jms-2026-poster.jpg',
            'video_date' => '2026-12-14',
            'is_published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        if (Schema::hasTable('videos')) {
            DB::table('videos')->where('video_path', self::PATH)->delete();
        }
    }
};
