<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Formation et équipement de jeunes des communautés de Karma : slide en tête du carrousel.
return new class extends Migration
{
    private const IMAGE = 'images/hero/formation-jeunes-communautes-karma.webp';

    public function up(): void
    {
        if (DB::table('hero_slides')->where('image_path', self::IMAGE)->exists()) {
            return;
        }

        DB::table('hero_slides')->increment('sort_order');

        $now = now();
        DB::table('hero_slides')->insert([
            'type' => 'image',
            'title' => 'Formation et équipement des jeunes des communautés',
            'image_path' => self::IMAGE,
            'video_url' => null,
            'lines_fr' => null,
            'lines_en' => null,
            'copy_fr' => 'Néré Mining a formé et équipé des jeunes des communautés impactées par la mine de Riverstone Karma',
            'copy_en' => 'Néré Mining trained and equipped young people from the communities impacted by the Riverstone Karma mine',
            'link' => 'sustainability',
            // Photo de groupe très large : montrée en entière sur téléphone
            'show_whole' => true,
            'is_active' => true,
            'sort_order' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        DB::table('hero_slides')->where('image_path', self::IMAGE)->delete();
    }
};
