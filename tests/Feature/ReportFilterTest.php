<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportFilterTest extends TestCase
{
    use RefreshDatabase;

    private function sampleReport(): Report
    {
        $student = User::factory()->create(['name' => 'Budi Santoso']);
        $building = Building::create(['name' => 'Gedung A']);
        $room = $building->rooms()->create(['name' => 'Lab 1', 'floor' => 1]);
        $category = Category::create(['name' => 'AC menyala']);

        $report = Report::create([
            'user_id' => $student->id,
            'room_id' => $room->id,
            'category_id' => $category->id,
            'description' => 'AC menyala padahal ruangan kosong.',
            'status' => 'reported',
        ]);
        $report->histories()->create([
            'changed_by' => $student->id, 'from_status' => null, 'to_status' => 'reported',
        ]);

        return $report;
    }

    public function test_admin_can_apply_all_report_filters_without_error(): void
    {
        $report = $this->sampleReport();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('admin.laporan.index', [
                'q' => 'Budi',
                'building_id' => $report->room->building_id,
                'floor' => $report->room->floor,
                'room_id' => $report->room_id,
                'category_id' => $report->category_id,
                'from' => now()->subDay()->toDateString(),
                'to' => now()->addDay()->toDateString(),
                'sort' => 'oldest',
                'status' => 'reported',
            ]))
            ->assertOk();
    }

    public function test_pemimpin_can_apply_all_recap_filters_without_error(): void
    {
        $report = $this->sampleReport();

        $this->actingAs(User::factory()->create(['role' => 'pemimpin']))
            ->get(route('pemimpin.rekapitulasi', [
                'q' => 'Budi',
                'month' => now()->month,
                'year' => now()->year,
                'building_id' => $report->room->building_id,
                'floor' => $report->room->floor,
                'room_id' => $report->room_id,
                'category_id' => $report->category_id,
                'status' => 'reported',
                'sort' => 'oldest',
            ]))
            ->assertOk();
    }

    public function test_pemimpin_can_filter_recap_by_date_range(): void
    {
        $this->sampleReport();

        $this->actingAs(User::factory()->create(['role' => 'pemimpin']))
            ->get(route('pemimpin.rekapitulasi', [
                'from' => now()->subDay()->toDateString(),
                'to' => now()->addDay()->toDateString(),
            ]))
            ->assertOk();
    }
}
