<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Category;
use App\Models\Report;
use App\Models\Room;
use App\Models\User;
use App\Support\FacilityLayout;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationMasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_the_two_buildings_with_exact_room_layout(): void
    {
        $this->seed();

        $dewi = Building::where('name', 'Gedung Dewi Sartika')->firstOrFail();
        $ki = Building::where('name', 'Gedung Ki Hajar Dewantara')->firstOrFail();

        $this->assertSame(2, Building::count());
        $this->assertSame(22, $dewi->rooms()->count());
        $this->assertSame(21, $ki->rooms()->count());
        $this->assertSame(43, Room::count());

        $this->assertSame(0, Room::where('name', 'like', 'VICLAB%')->count());
        $this->assertSame(0, $dewi->rooms()->where('name', 'like', 'FIKLAB%')->count());

        foreach ([201, 202, 203, 204, 301, 302, 303, 304, 401, 402, 403, 404] as $number) {
            $this->assertDatabaseHas('rooms', [
                'building_id' => $dewi->id,
                'name' => 'Ruang '.$number,
                'floor' => intdiv($number, 100),
            ]);
            $this->assertDatabaseHas('rooms', [
                'building_id' => $ki->id,
                'name' => 'FIKLAB '.$number,
                'floor' => intdiv($number, 100),
            ]);
        }

        foreach (['Ruang Sekretariat BEM FIK', 'Playground'] as $name) {
            $this->assertDatabaseHas('rooms', ['building_id' => $dewi->id, 'name' => $name]);
        }
        foreach (['Selasar', 'Digi Lab', 'Masjid', 'Ruang TU', 'Ruang Dosen', 'Ruang KSM Robotik'] as $name) {
            $this->assertDatabaseHas('rooms', ['building_id' => $ki->id, 'name' => $name]);
        }

        // Nomor sama di gedung berbeda wajib punya identitas database masing-masing.
        $this->assertNotSame(
            $dewi->rooms()->where('name', 'Ruang 201')->value('id'),
            $ki->rooms()->where('name', 'FIKLAB 201')->value('id'),
        );

        // Nama sama di lantai berbeda harus menjadi baris ruangan yang berbeda.
        $this->assertSame(4, $dewi->rooms()->where('name', 'Toilet Pria')->count());
        $this->assertSame(4, $dewi->rooms()->where('name', 'Toilet Wanita')->count());
        $this->assertSame(2, $ki->rooms()->where('name', 'Toilet Pria')->count());
        $this->assertSame(1, $ki->rooms()->where('name', 'Toilet Wanita')->count());
    }

    public function test_seeder_is_idempotent_and_preserves_real_reports(): void
    {
        $this->seed();

        $room = Room::where('name', 'Ruang 201')->firstOrFail();
        $real = Report::create([
            'user_id' => User::factory()->create()->id,
            'room_id' => $room->id,
            'category_id' => Category::firstOrFail()->id,
            'description' => 'Laporan pengguna asli tidak boleh hilang.',
            'status' => 'reported',
        ]);

        $this->seed();

        $this->assertSame(2, Building::count());
        $this->assertSame(43, Room::count());
        $this->assertSame(121, Report::count());
        $this->assertSame(120, Report::where('is_demo', true)->count());
        $this->assertModelExists($real);
        $this->assertFalse($real->fresh()->is_demo);
    }

    public function test_seeder_adds_demo_reports_even_when_real_reports_already_exist(): void
    {
        $building = Building::create(['name' => 'Gedung Dewi Sartika']);
        $room = $building->rooms()->create(['name' => 'Ruang 201', 'floor' => 2]);
        $real = Report::create([
            'user_id' => User::factory()->create()->id,
            'room_id' => $room->id,
            'category_id' => Category::create(['name' => 'Lampu mati'])->id,
            'description' => 'Laporan pengguna asli sebelum seeder dijalankan.',
            'status' => 'reported',
        ]);

        $this->seed();

        $this->assertSame(121, Report::count());
        $this->assertSame(120, Report::where('is_demo', true)->count());
        $this->assertModelExists($real);
        $this->assertFalse($real->fresh()->is_demo);
    }

    public function test_report_form_offers_only_rooms_of_the_chosen_building(): void
    {
        $this->seed();

        $dewi = Building::where('name', 'Gedung Dewi Sartika')->firstOrFail();
        $ki = Building::where('name', 'Gedung Ki Hajar Dewantara')->firstOrFail();
        $legacy = Building::create(['name' => 'Gedung Lama']);
        $legacy->rooms()->create(['name' => 'Ruang Lama']);
        $user = User::where('email', DatabaseSeeder::DEMO_EMAILS[0])->firstOrFail();

        $html = $this->actingAs($user)->get(route('mahasiswa.laporan.create'))->assertOk()->getContent();
        preg_match('/data-rooms="([^"]+)"/', $html, $match);
        $map = json_decode(html_entity_decode($match[1] ?? ''), true);

        $dewiNames = collect($map[$dewi->id] ?? [])->pluck('name');
        $kiNames = collect($map[$ki->id] ?? [])->pluck('name');

        $this->assertContains('Ruang 201', $dewiNames);
        $this->assertNotContains('FIKLAB 201', $dewiNames);
        $this->assertContains('FIKLAB 201', $kiNames);
        $this->assertNotContains('Ruang 201', $kiNames);
        $this->assertSame(2, collect($map[$dewi->id])->firstWhere('name', 'Ruang 201')['floor']);
        $this->assertSame(2, collect($map[$ki->id])->firstWhere('name', 'FIKLAB 201')['floor']);
        $this->assertArrayNotHasKey($legacy->id, $map);
    }

    public function test_report_room_must_belong_to_the_selected_building(): void
    {
        $this->seed();

        $dewi = Building::where('name', 'Gedung Dewi Sartika')->firstOrFail();
        $kiRoom = Building::where('name', 'Gedung Ki Hajar Dewantara')->firstOrFail()
            ->rooms()->where('name', 'FIKLAB 201')->firstOrFail();
        $user = User::where('email', DatabaseSeeder::DEMO_EMAILS[0])->firstOrFail();

        $this->actingAs($user)->post(route('mahasiswa.laporan.store'), [
            'building_id' => $dewi->id,
            'room_id' => $kiRoom->id,
            'category_id' => Category::firstOrFail()->id,
            'description' => 'AC menyala padahal ruangan sedang kosong.',
        ])->assertSessionHasErrors('room_id');
    }

    public function test_report_detail_shows_building_floor_and_room(): void
    {
        $this->seed();

        $dewi = Building::where('name', 'Gedung Dewi Sartika')->firstOrFail();
        $room = $dewi->rooms()->where('name', 'Ruang 202')->firstOrFail();
        $user = User::where('email', DatabaseSeeder::DEMO_EMAILS[0])->firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($user)->post(route('mahasiswa.laporan.store'), [
            'building_id' => $dewi->id,
            'room_id' => $room->id,
            'category_id' => $category->id,
            'description' => 'Lampu ruangan berkedip sejak pagi.',
        ])->assertRedirect();

        $report = Report::latest('id')->firstOrFail();

        $this->actingAs($user)->get(route('laporan.show', $report))->assertOk()
            ->assertSee('Gedung Dewi Sartika')
            ->assertSee('Lantai 2 · Ruang 202');
    }

    public function test_viclab_rooms_under_ki_hajar_are_renamed_to_fiklab(): void
    {
        $ki = Building::firstOrCreate(['name' => 'Gedung Ki Hajar Dewantara']);
        $ki->rooms()->where('name', 'FIKLAB 201')->delete();
        $legacy = $ki->rooms()->create(['name' => 'VICLAB 201', 'floor' => 2]);
        $other = Building::create(['name' => 'Gedung Lain']);
        $otherRoom = $other->rooms()->create(['name' => 'VICLAB 301', 'floor' => 3]);
        $report = $this->reportIn($legacy);

        FacilityLayout::normalizeLegacyViclab();

        $this->assertSame('FIKLAB 201', $legacy->fresh()->name);
        $this->assertSame($legacy->id, $report->fresh()->room_id);
        $this->assertSame('VICLAB 301', $otherRoom->fresh()->name);
    }

    public function test_legacy_viclab_reports_move_to_existing_fiklab_room(): void
    {
        $ki = Building::firstOrCreate(['name' => 'Gedung Ki Hajar Dewantara']);
        $legacy = $ki->rooms()->create(['name' => 'VICLAB 202', 'floor' => 2]);
        $target = $ki->rooms()->firstOrCreate(['name' => 'FIKLAB 202', 'floor' => 2]);
        $report = $this->reportIn($legacy);

        FacilityLayout::normalizeLegacyViclab();

        $this->assertModelMissing($legacy);
        $this->assertSame($target->id, $report->fresh()->room_id);
    }

    public function test_seeder_creates_varied_dummy_reports_for_both_buildings(): void
    {
        $this->seed();

        $this->assertSame(120, Report::count());
        $this->assertSame(120, Report::where('is_demo', true)->count());
        $this->assertSame(0, Report::where('is_demo', false)->count());

        $dewi = Building::where('name', 'Gedung Dewi Sartika')->firstOrFail();
        $ki = Building::where('name', 'Gedung Ki Hajar Dewantara')->firstOrFail();
        $this->assertGreaterThan(0, $dewi->reports()->count());
        $this->assertGreaterThan(0, $ki->reports()->count());

        foreach (Room::all() as $room) {
            $this->assertGreaterThanOrEqual(2, $room->reports()->count(), $room->label());
        }

        foreach (array_keys(Report::LABELS) as $status) {
            $this->assertGreaterThan(0, Report::where('status', $status)->count(), $status);
        }

        $this->assertGreaterThanOrEqual(8, Report::distinct()->count('category_id'));
        $this->assertSame(0, Report::whereHas('room.building', fn ($query) => $query->whereNotIn(
            'name', array_keys(FacilityLayout::BUILDINGS)
        ))->count());
    }

    public function test_purge_removes_legacy_buildings_rooms_and_their_reports(): void
    {
        $this->seed();

        $legacy = Building::create(['name' => 'Gedung A']);
        $legacyRoom = $legacy->rooms()->create(['name' => 'Lab Lama', 'floor' => 1]);
        $legacyReport = $this->reportIn($legacyRoom);

        $room = Building::where('name', 'Gedung Dewi Sartika')->firstOrFail()
            ->rooms()->where('name', 'Ruang 201')->firstOrFail();
        $realReport = Report::create([
            'user_id' => User::factory()->create()->id,
            'room_id' => $room->id,
            'category_id' => Category::create(['name' => 'Lampu mati'])->id,
            'description' => 'Lampu ruangan mati sejak pagi.',
            'status' => 'reported',
        ]);

        FacilityLayout::purgeLegacyData();

        $this->assertModelMissing($legacy);
        $this->assertModelMissing($legacyRoom);
        $this->assertModelMissing($legacyReport);
        $this->assertModelExists($realReport);
        $this->assertSame(2, Building::count());
        $this->assertSame(43, Room::count());
    }

    public function test_report_filter_supports_floor_and_room(): void
    {
        $this->seed();

        $floorTwo = Report::whereHas('room', fn ($query) => $query->where('floor', 2))->count();
        $this->assertGreaterThan(0, $floorTwo);
        $this->assertSame($floorTwo, Report::filter(['floor' => 2])->count());

        $room = Room::where('name', 'FIKLAB 201')->firstOrFail();
        $this->assertGreaterThan(0, $room->reports()->count());
        $this->assertSame($room->reports()->count(), Report::filter(['room_id' => $room->id])->count());
    }

    public function test_admin_room_list_can_filter_by_building_floor_and_name(): void
    {
        $this->seed();
        $admin = User::factory()->create(['role' => 'admin']);
        $dewi = Building::where('name', 'Gedung Dewi Sartika')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.ruangan.index', [
            'building_id' => $dewi->id,
            'floor' => 2,
        ]))->assertOk();

        $rooms = $response->viewData('rooms');
        $this->assertSame(6, $rooms->count());
        $this->assertTrue($rooms->every(fn (Room $room) => $room->floor === 2 && $room->building_id === $dewi->id));

        $response = $this->actingAs($admin)->get(route('admin.ruangan.index', ['q' => 'Ruang 301']))->assertOk();
        $this->assertSame(1, $response->viewData('rooms')->count());
        $this->assertSame('Ruang 301', $response->viewData('rooms')->first()->name);
    }

    public function test_admin_and_pemimpin_report_pages_accept_floor_filter(): void
    {
        $this->seed();
        $admin = User::factory()->create(['role' => 'admin']);
        $pemimpin = User::factory()->create(['role' => 'pemimpin']);
        $expected = Report::filter(['floor' => 2])->count();
        $this->assertGreaterThan(0, $expected);

        $this->actingAs($admin)->get(route('admin.laporan.index', ['floor' => 2]))
            ->assertOk()
            ->assertViewHas('reports', fn ($reports) => $reports->total() === $expected);

        $this->actingAs($pemimpin)->get(route('pemimpin.rekapitulasi', ['floor' => 2]))
            ->assertOk()
            ->assertViewHas('reports', fn ($reports) => $reports->total() === $expected);
    }

    public function test_admin_room_management_stores_and_updates_floor(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $building = Building::create(['name' => 'Gedung Uji']);

        $this->actingAs($admin)->post(route('admin.ruangan.store'), [
            'building_id' => $building->id,
            'name' => 'Ruang 201',
            'floor' => 2,
        ])->assertSessionHasNoErrors();

        $room = $building->rooms()->where('name', 'Ruang 201')->firstOrFail();
        $this->assertSame(2, $room->floor);

        $this->actingAs($admin)->put(route('admin.ruangan.update', $room), [
            'building_id' => $building->id,
            'name' => 'Ruang 201',
            'floor' => 3,
        ])->assertSessionHasNoErrors();

        $this->assertSame(3, $room->fresh()->floor);
    }

    private function reportIn(Room $room): Report
    {
        return Report::create([
            'user_id' => User::factory()->create()->id,
            'room_id' => $room->id,
            'category_id' => Category::create(['name' => 'AC menyala'])->id,
            'description' => 'AC menyala padahal ruangan kosong.',
            'status' => 'reported',
        ]);
    }
}
