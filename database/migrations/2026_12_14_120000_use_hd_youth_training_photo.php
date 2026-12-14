<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Photo de la formation des jeunes remplacée par une version agrandie et plus nette.
return new class extends Migration
{
    private const OLD = 'images/hero/formation-jeunes-communautes-karma.webp';
    private const NEW = 'images/hero/formation-jeunes-communautes-karma-hd.webp';

    public function up(): void
    {
        DB::table('hero_slides')->where('image_path', self::OLD)->update(['image_path' => self::NEW, 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('hero_slides')->where('image_path', self::NEW)->update(['image_path' => self::OLD, 'updated_at' => now()]);
    }
};
