<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The home carousel shows, for each slide, a big title (one or more lines),
 * a small linked card and a link, in French and English. Those texts were
 * written in the home view; they now live on the slide so the admin can edit them.
 */
return new class extends Migration
{
    /** Texts the home page showed until now, keyed by the image file name. */
    private const CURRENT_TEXTS = [
        '7I0F6l1lmLkgswXMdTDm4ayucFaHUgcMJcnzn0im' => [
            'lines_fr' => "Groupe aurifère burkinabè :\nNéré Mining",
            'lines_en' => "Burkinabè gold group:\nNéré Mining",
            'copy_fr'  => 'Une entreprise minière à ancrage national',
            'copy_en'  => 'A mining company rooted in the national economy',
            'link'     => 'company',
        ],
        'H7eEolBtJlKwU8I1VCj8iU4g6G0cNthAfc55kopr' => [
            'lines_fr' => "Riverstone\nKarma",
            'lines_en' => "Riverstone\nKarma",
            'copy_fr'  => 'Une mine en exploitation : Riverstone Karma',
            'copy_en'  => 'An operating mine: Riverstone Karma',
            'link'     => 'karma',
        ],
        'UCrXfKr1OeYXovqWbAyM48WdKySdWoGQgpc99SGs' => [
            'lines_fr' => "Un portefeuille\nen développement",
            'lines_en' => "A portfolio\nin development",
            'copy_fr'  => "Des activités d'exploration et un portefeuille en développement",
            'copy_en'  => 'Exploration activities and a development portfolio',
            'link'     => 'projects',
        ],
        'Aqlk75ywPYBXsQWFa0Z7pRFKAdLsajbcqDPSY3FV' => [
            'lines_fr' => "Une valeur\npartagée",
            'lines_en' => "Shared\nvalue",
            'copy_fr'  => 'Une ambition fondée sur la performance, la responsabilité et la création de valeur partagée',
            'copy_en'  => 'An ambition based on performance, responsibility and shared value creation',
            'link'     => 'sustainability',
        ],
    ];

    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->string('lines_fr', 160)->nullable()->after('caption');
            $table->string('lines_en', 160)->nullable()->after('lines_fr');
            $table->string('copy_fr', 200)->nullable()->after('lines_en');
            $table->string('copy_en', 200)->nullable()->after('copy_fr');
            $table->string('link', 255)->nullable()->after('copy_en');
        });

        foreach (self::CURRENT_TEXTS as $file => $texts) {
            DB::table('hero_slides')
                ->where('image_path', 'like', '%' . $file . '%')
                ->whereNull('lines_fr')
                ->update($texts);
        }
    }

    public function down(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->dropColumn(['lines_fr', 'lines_en', 'copy_fr', 'copy_en', 'link']);
        });
    }
};
