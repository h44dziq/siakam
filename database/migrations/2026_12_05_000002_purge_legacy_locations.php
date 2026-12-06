<?php

use App\Support\FacilityLayout;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Ganti data gedung/ruangan lama dengan dua gedung resmi. Laporan dummy
     * pada lokasi lama ikut dihapus; laporan pada lokasi resmi tetap utuh.
     */
    public function up(): void
    {
        FacilityLayout::sync();
        FacilityLayout::purgeLegacyData();
    }

    public function down(): void
    {
        // Data lama tidak bisa dipulihkan; pembersihan ini sengaja tidak di-rollback.
    }
};
