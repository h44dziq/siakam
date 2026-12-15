<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function seedReports(): void
    {
        $building = Building::create(['name' => 'Gedung A']);
        $room = $building->rooms()->create(['name' => 'Lab 1']);
        $category = Category::create(['name' => 'AC menyala']);
        $user = User::factory()->create();

        foreach (['reported', 'in_progress', 'resolved'] as $status) {
            $report = Report::create([
                'user_id' => $user->id,
                'room_id' => $room->id,
                'category_id' => $category->id,
                'description' => 'AC menyala padahal ruangan kosong.',
                'status' => $status,
            ]);
            $report->histories()->create([
                'changed_by' => $user->id,
                'from_status' => null,
                'to_status' => 'reported',
            ]);
        }
    }

    public function test_mahasiswa_pages_render(): void
    {
        $this->seedReports();
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('mahasiswa.dashboard'))->assertOk();
        $this->actingAs($user)->get(route('mahasiswa.riwayat'))->assertOk();
        $this->actingAs($user)->get(route('mahasiswa.laporan.create'))->assertOk();
        $this->actingAs($user)->get(route('profil.edit'))->assertOk();
    }

    public function test_admin_has_one_report_workspace_and_legacy_url_redirects(): void
    {
        $this->seedReports();
        $admin = User::factory()->create(['role' => 'admin']);

        $this
            ->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.laporan.index'));
        $this
            ->actingAs($admin)
            ->get(route('admin.rekapitulasi'))
            ->assertRedirect(route('admin.laporan.index'));

        $this
            ->actingAs($admin)
            ->get(route('admin.laporan.index'))
            ->assertOk()
            ->assertSee('Laporan')
            ->assertSee('3');

        $this
            ->actingAs($admin)
            ->get(route('admin.laporan.index', ['status' => 'resolved']))
            ->assertOk()
            ->assertSee('Selesai');

        foreach (['admin.gedung.index', 'admin.ruangan.index', 'admin.kategori.index', 'admin.users'] as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }
    }

    public function test_pemimpin_dashboard_and_recap_are_separate_pages(): void
    {
        $this->seedReports();
        $pemimpin = User::factory()->create(['role' => 'pemimpin']);

        $this
            ->actingAs($pemimpin)
            ->get(route('pemimpin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Gedung A')
            ->assertSee('3');

        $this
            ->actingAs($pemimpin)
            ->get(route('pemimpin.rekapitulasi'))
            ->assertOk()
            ->assertSee('Rekapitulasi laporan')
            ->assertSee('Gedung A');

        foreach (['pemimpin.analytics', 'pemimpin.monitoring', 'pemimpin.insight'] as $route) {
            $this
                ->actingAs($pemimpin)
                ->get(route($route))
                ->assertRedirect(route('pemimpin.dashboard'));
        }

        $this
            ->actingAs($pemimpin)
            ->get(route('pemimpin.rekapitulasi', ['year' => now()->year, 'status' => 'resolved']))
            ->assertOk();
    }

    public function test_sidebar_navigation_matches_each_role(): void
    {
        $cases = [
            'mahasiswa' => ['mahasiswa.dashboard', ['Dashboard', 'Buat Laporan', 'Riwayat Laporan', 'Profil']],
            'admin' => ['admin.laporan.index', ['Laporan', 'Data Fasilitas', 'Pengguna', 'Profil']],
            'pemimpin' => ['pemimpin.dashboard', ['Dashboard', 'Rekapitulasi', 'Profil']],
        ];

        foreach ($cases as $role => [$home, $labels]) {
            $user = User::factory()->create(['role' => $role, 'name' => 'Pengguna '.$role]);

            $response = $this->actingAs($user)->get(route($home));

            $response
                ->assertOk()
                ->assertSee('class="sidebar"', false)
                ->assertSee('aria-label="Navigasi utama"', false)
                ->assertDontSee('masthead', false)
                ->assertSee('Keluar')
                ->assertSee($user->name)
                ->assertSee($user->roleLabel());

            foreach ($labels as $label) {
                $response->assertSee($label);
            }
        }
    }

    public function test_invalid_status_filter_does_not_break_student_history(): void
    {
        $this->seedReports();
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->get(route('mahasiswa.riwayat', ['status' => 'bogus']))
            ->assertOk();
    }

    public function test_student_history_search_filters_and_keeps_tab_counts(): void
    {
        $user = User::factory()->create();
        $building = Building::create(['name' => 'Gedung A']);
        $room = $building->rooms()->create(['name' => 'Lab 1']);
        $category = Category::create(['name' => 'Lampu']);

        $match = Report::create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'category_id' => $category->id,
            'description' => 'Lampu di koridor padam.',
            'status' => 'reported',
        ]);
        $other = Report::create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'category_id' => $category->id,
            'description' => 'Keran wastafel bocor.',
            'status' => 'resolved',
        ]);

        // Pencarian teks memfilter hasil, tetapi jumlah tab tetap dari semua laporan.
        $this->actingAs($user)
            ->get(route('mahasiswa.riwayat', ['q' => 'koridor']))
            ->assertOk()
            ->assertSee(route('laporan.show', $match))
            ->assertDontSee(route('laporan.show', $other))
            ->assertSee('Semua <span class="tab-count">2</span>', false);

        // Nomor laporan dengan format "#117" juga bisa dicari.
        $this->actingAs($user)
            ->get(route('mahasiswa.riwayat', ['q' => '#'.$match->id]))
            ->assertOk()
            ->assertSee(route('laporan.show', $match))
            ->assertDontSee(route('laporan.show', $other));
    }

    public function test_monitoring_year_filter_ids_are_unique(): void
    {
        $this->seedReports();
        $pemimpin = User::factory()->create(['role' => 'pemimpin']);

        $html = $this
            ->actingAs($pemimpin)
            ->get(route('pemimpin.dashboard'))
            ->assertOk()
            ->getContent();

        $this->assertSame(1, substr_count($html, 'id="year"'));
    }

    public function test_institutional_footer_is_present_on_internal_pages(): void
    {
        $this->seedReports();
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('mahasiswa.dashboard'))
            ->assertOk()
            ->assertSee('SIAKAM')
            ->assertSee('FIK UPN')
            ->assertSee('Kampus Pondok Labu')
            ->assertSee('Jakarta Selatan');
    }

    public function test_reports_can_be_exported_as_csv(): void
    {
        $this->seedReports();
        Report::first()->update(['description' => '=2+2']);
        $admin = User::factory()->create(['role' => 'admin']);
        $pemimpin = User::factory()->create(['role' => 'pemimpin']);

        foreach ([
            route('admin.laporan.export'),
            route('pemimpin.export'),
        ] as $url) {
            $response = $this->actingAs($url === route('pemimpin.export') ? $pemimpin : $admin)->get($url);
            $response->assertOk();
            $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
            $this->assertStringContainsString("'=2+2", $response->streamedContent());
        }
    }
}
