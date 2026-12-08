<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Fête de l'Indépendance (11 décembre) : une slide vidéo et une slide photo en
 * tête du carrousel. Les visuels portent déjà le grand titre, les slides n'ont
 * donc qu'une carte. Elles se masquent ou se suppriment depuis l'admin.
 *
 * show_whole : visuel avec texte intégré, montré en entier (sans recadrage) sur
 * les écrans en hauteur comme les téléphones.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('hero_slides', 'show_whole')) {
            Schema::table('hero_slides', function (Blueprint $table) {
                $table->boolean('show_whole')->default(false)->after('is_active');
            });
        }

        $slides = [
            [
                'type' => 'video',
                'title' => 'Fête de l’Indépendance 2026 (vidéo)',
                'image_path' => 'images/hero/fete-independance-team-karma.webp',
                'video_url' => 'videos/hero/fete-independance-11-decembre.mp4',
                'copy_fr' => 'Team Karma : fiers de nos racines, unis pour bâtir l’avenir du Burkina Faso',
                'copy_en' => 'Team Karma: proud of our roots, united to build Burkina Faso’s future',
                'link' => 'careers',
            ],
            [
                'type' => 'image',
                'title' => 'Fête de l’Indépendance 2026 (photo)',
                'image_path' => 'images/hero/fete-independance-11-decembre.webp',
                'video_url' => null,
                'copy_fr' => 'Néré Mining souhaite une bonne fête de l’Indépendance à tous les Burkinabè',
                'copy_en' => 'Néré Mining wishes all Burkinabè a happy Independence Day',
                'link' => 'company',
            ],
        ];

        $missing = array_values(array_filter($slides, fn ($s) => ! DB::table('hero_slides')->where('image_path', $s['image_path'])->exists()));
        if (! $missing) {
            return;
        }

        DB::table('hero_slides')->increment('sort_order', count($missing));

        $now = now();
        foreach ($missing as $i => $slide) {
            DB::table('hero_slides')->insert($slide + [
                'lines_fr' => null, 'lines_en' => null, 'show_whole' => true,
                'is_active' => true, 'sort_order' => $i, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('hero_slides')->whereIn('image_path', [
            'images/hero/fete-independance-team-karma.webp',
            'images/hero/fete-independance-11-decembre.webp',
        ])->delete();

        if (Schema::hasColumn('hero_slides', 'show_whole')) {
            Schema::table('hero_slides', fn (Blueprint $table) => $table->dropColumn('show_whole'));
        }
    }
};
