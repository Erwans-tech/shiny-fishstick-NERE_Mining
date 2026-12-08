<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Faute de frappe saisie dans l'admin : « NEMMBA » au lieu de « NEEMBA »
return new class extends Migration
{
    public function up(): void
    {
        DB::table('partners')->where('name', 'NEMMBA')->update(['name' => 'NEEMBA', 'updated_at' => now()]);
    }

    public function down(): void
    {
        //
    }
};
