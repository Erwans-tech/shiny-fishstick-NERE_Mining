<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Home carousel slide with the latest HR figures (seniority), over the
 * Team Karma photo from the JMS 2026. Added once, at the end of the carousel;
 * it can then be edited, moved or hidden in the admin like any other slide.
 */
return new class extends Migration
{
    private const IMAGE = 'images/hero/team-karma-une-vraie-famille.webp';

    public function up(): void
    {
        if (DB::table('hero_slides')->where('image_path', self::IMAGE)->exists()) {
            return;
        }

        DB::table('hero_slides')->insert([
            'type'       => 'image',
            'title'      => 'RH – une vraie famille (JMS 2026)',
            'image_path' => self::IMAGE,
            'lines_fr'   => "Néré Mining :\nune vraie famille !",
            'lines_en'   => "Néré Mining:\na true family!",
            'copy_fr'    => "7,7 ans d'ancienneté moyenne · trois collaborateurs sur quatre ont plus de cinq ans d'ancienneté · 44 % plus de dix ans",
            'copy_en'    => "7.7 years' average length of service · three in four employees have been here over five years · 44% over ten years",
            'link'       => 'careers',
            'is_active'  => true,
            'sort_order' => ((int) DB::table('hero_slides')->max('sort_order')) + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('hero_slides')->where('image_path', self::IMAGE)->delete();
    }
};
