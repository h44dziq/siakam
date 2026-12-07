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
            ->assertSee('Laporan fasilitas')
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
            ->assertSee('Dashboard eksekutif')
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
            $user = User::factory()->create(['role' => $role, 'name' => 'Pengguna ' . $role]);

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

    public function test_institutional_footer_is_present_on_public_and_internal_pages(): void
    {
        $this->seedReports();
        $user = User::factory()->create();

        foreach ([
            $this->get(route('login')),
            $this->actingAs($user)->get(route('mahasiswa.dashboard')),
        ] as $response) {
            $response
                ->assertOk()
                ->assertSee('Fakultas Ilmu Komputer')
                ->assertSee('Jl. RS. Fatmawati')
                ->assertSee('fik@upnvj.ac.id')
                ->assertSee('+62 851-8455-4123')
                ->assertSee('instagram.com/fikupnvj')
                ->assertSee('youtube.com/@fikupnvj')
                ->assertSee('images/logo-upn.png', false);
        }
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
