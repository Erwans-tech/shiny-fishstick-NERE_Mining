<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Les partenaires de l'accueil (État burkinabè, Chambre des mines) étaient écrits
 * dans le code et la page Partenaires affichait une liste figée. Ils passent en base
 * pour être gérés depuis l'admin, avec un nom et une catégorie en anglais.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            if (! Schema::hasColumn('partners', 'name_en')) {
                $table->string('name_en')->nullable()->after('name');
            }
            if (! Schema::hasColumn('partners', 'category_en')) {
                $table->string('category_en', 80)->nullable()->after('category');
            }
        });

        $builtIn = [
            [
                'name' => 'État burkinabè', 'name_en' => 'Government of Burkina Faso',
                'category' => 'Ministère des Mines', 'category_en' => 'State · Mining Ministry',
                'logo_path' => 'images/partners/armoiries-burkina-faso.jpg', 'website_url' => null,
            ],
            [
                'name' => 'Chambre des mines du Burkina', 'name_en' => 'Burkina Mining Chamber',
                'category' => 'Représentation du secteur minier', 'category_en' => 'Mining industry representative',
                'logo_path' => 'images/partners/chambre-des-mines-burkina.png', 'website_url' => 'https://www.chambredesmines.bf',
            ],
        ];

        $missing = array_values(array_filter($builtIn, fn ($p) => ! DB::table('partners')->where('logo_path', $p['logo_path'])->exists()));
        if (! $missing) {
            return;
        }

        // Les partenaires d'origine restent en tête, comme avant sur l'accueil
        DB::table('partners')->increment('sort_order', count($missing));

        $now = now();
        foreach ($missing as $i => $p) {
            DB::table('partners')->insert($p + [
                'is_published' => true, 'sort_order' => $i, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn(['name_en', 'category_en']);
        });
    }
};
