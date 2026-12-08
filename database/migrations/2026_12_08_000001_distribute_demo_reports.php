<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Seeder lama memakai modulo 2 sehingga akun demo ketiga
     * (2310512003) tidak pernah mendapat laporan. Bagi ulang laporan
     * demo secara merata ke ketiga akun dan samakan pencatat riwayat awal.
     */
    public function up(): void
    {
        $reporterIds = DB::table('users')
            ->whereIn('email', [
                '2310512001@mahasiswa.upnvj.ac.id',
                '2310512002@mahasiswa.upnvj.ac.id',
                '2310512003@mahasiswa.upnvj.ac.id',
            ])
            ->orderBy('id')
            ->pluck('id')
            ->all();

        if (count($reporterIds) < 3) {
            return;
        }

        $reportIds = DB::table('reports')
            ->where('is_demo', true)
            ->orderBy('id')
            ->pluck('id');

        foreach ($reportIds as $index => $reportId) {
            $userId = $reporterIds[$index % count($reporterIds)];

            DB::table('reports')
                ->where('id', $reportId)
                ->update(['user_id' => $userId]);

            DB::table('report_status_histories')
                ->where('report_id', $reportId)
                ->whereNull('from_status')
                ->update(['changed_by' => $userId]);
        }
    }

    public function down(): void
    {
        // Pembagian ulang data demo tidak dibalik.
    }
};
