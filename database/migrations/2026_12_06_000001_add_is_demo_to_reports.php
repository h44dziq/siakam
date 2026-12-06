<?php

use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('reports', 'is_demo')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->boolean('is_demo')->default(false)->index();
            });
        }

        // Laporan lama dari akun demo ditandai sekali, tanpa menyentuh laporan pengguna lain.
        $demoUserIds = DB::table('users')
            ->whereIn('email', DatabaseSeeder::DEMO_EMAILS)
            ->pluck('id');

        DB::table('reports')->whereIn('user_id', $demoUserIds)->update(['is_demo' => true]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('reports', 'is_demo')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->dropColumn('is_demo');
            });
        }
    }
};
