<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Fête de l'Indépendance : vidéo de la Team Karma, placée juste après les deux slides au drapeau.
return new class extends Migration
{
    private const POSTER = 'images/hero/fete-independance-team-karma-video.webp';

    public function up(): void
    {
        if (DB::table('hero_slides')->where('image_path', self::POSTER)->exists()) {
            return;
        }

        $after = DB::table('hero_slides')
            ->where('image_path', 'images/hero/fete-independance-drapeau.webp')
            ->value('sort_order');
        $position = $after === null ? 0 : $after + 1;

        DB::table('hero_slides')->where('sort_order', '>=', $position)->increment('sort_order');

        $now = now();
        DB::table('hero_slides')->insert([
            'type' => 'video',
            'title' => 'Fête de l’Indépendance 2026 (vidéo Team Karma)',
            'image_path' => self::POSTER,
            'video_url' => 'videos/hero/fete-independance-team-karma.mp4',
            'lines_fr' => null,
            'lines_en' => null,
            'copy_fr' => 'Unis par Néré Mining : la Team Karma célèbre l’Indépendance du Burkina Faso',
            'copy_en' => 'United by Néré Mining: Team Karma celebrates Burkina Faso’s Independence',
            'link' => 'careers',
            'show_whole' => true,
            'is_active' => true,
            'sort_order' => $position,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        DB::table('hero_slides')->where('image_path', self::POSTER)->delete();
    }
};
