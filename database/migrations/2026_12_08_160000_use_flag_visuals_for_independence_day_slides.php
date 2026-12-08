<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Fête de l'Indépendance : les visuels au drapeau remplacent la première version.
return new class extends Migration
{
    private const SWAPS = [
        // ancienne affiche => [nouvelle affiche, ancienne vidéo, nouvelle vidéo]
        'images/hero/fete-independance-team-karma.webp' => [
            'images/hero/fete-independance-drapeau-video.webp',
            'videos/hero/fete-independance-11-decembre.mp4',
            'videos/hero/fete-independance-drapeau.mp4',
        ],
        'images/hero/fete-independance-11-decembre.webp' => [
            'images/hero/fete-independance-drapeau.webp', null, null,
        ],
    ];

    public function up(): void
    {
        foreach (self::SWAPS as $oldImage => [$newImage, $oldVideo, $newVideo]) {
            $changes = ['image_path' => $newImage, 'updated_at' => now()];
            if ($newVideo) {
                $changes['video_url'] = $newVideo;
            }
            DB::table('hero_slides')->where('image_path', $oldImage)->update($changes);
        }
    }

    public function down(): void
    {
        foreach (self::SWAPS as $oldImage => [$newImage, $oldVideo, $newVideo]) {
            $changes = ['image_path' => $oldImage];
            if ($oldVideo) {
                $changes['video_url'] = $oldVideo;
            }
            DB::table('hero_slides')->where('image_path', $newImage)->update($changes);
        }
    }
};
