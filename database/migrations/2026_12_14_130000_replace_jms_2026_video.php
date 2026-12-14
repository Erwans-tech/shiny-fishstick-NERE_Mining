<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Film JMS 2026 remplacé par la version finale (« NERE MINING JMS 2026 OK »).
return new class extends Migration
{
    private const OLD = 'videos/jms-2026-720p.mp4';
    private const NEW = 'videos/jms-2026-v2-720p.mp4';

    public function up(): void
    {
        if (Schema::hasTable('videos')) {
            DB::table('videos')->where('video_path', self::OLD)->update(['video_path' => self::NEW, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('videos')) {
            DB::table('videos')->where('video_path', self::NEW)->update(['video_path' => self::OLD, 'updated_at' => now()]);
        }
    }
};
