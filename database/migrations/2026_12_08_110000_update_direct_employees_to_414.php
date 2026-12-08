<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Latest HR figures: 414 direct employees (women and men). Only replaces the
 * old figure, so a value already changed in the admin is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_contents')
            ->where('section', 'home_stats')
            ->where('key', 'direct-employees')
            ->where('value_fr', '409')
            ->update(['value_fr' => '414', 'value_en' => '414', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('site_contents')
            ->where('section', 'home_stats')
            ->where('key', 'direct-employees')
            ->where('value_fr', '414')
            ->update(['value_fr' => '409', 'value_en' => '409', 'updated_at' => now()]);
    }
};
