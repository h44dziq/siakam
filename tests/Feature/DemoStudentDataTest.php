<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Report;
use App\Models\Room;
use App\Models\User;
use App\Support\ReportForecast;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoStudentDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_three_demo_students_with_valid_credentials(): void
    {
        $this->seed();

        $this->assertSame(3, User::where('role', 'mahasiswa')->count());

        foreach (DatabaseSeeder::DEMO_STUDENTS as $email => $name) {
            $user = User::where('email', $email)->firstOrFail();

            $this->assertSame($name, $user->name);
            $this->assertSame('mahasiswa', $user->role);
            $this->assertTrue($user->is_active);
            $this->assertNotSame('password', $user->password);
            $this->assertTrue(Hash::check('password', $user->password));
        }
    }

    public function test_demo_students_can_login_with_email_and_password(): void
    {
        $this->seed();

        $user = User::where('email', DatabaseSeeder::DEMO_EMAILS[0])->firstOrFail();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_demo_reports_are_split_evenly_and_owned_by_the_new_students(): void
    {
        $this->seed();

        $students = User::whereIn('email', DatabaseSeeder::DEMO_EMAILS)->get();
        $this->assertCount(3, $students);

        $counts = $students->map(
            fn (User $student) => Report::where('user_id', $student->id)->where('is_demo', true)->count()
        );

        $this->assertSame(194, $counts->sum());
        $this->assertLessThanOrEqual(1, $counts->max() - $counts->min());
        $this->assertSame(0, Report::where('is_demo', true)->whereNotIn('user_id', $students->pluck('id'))->count());

        $mismatch = DB::table('report_status_histories')
            ->join('reports', 'reports.id', '=', 'report_status_histories.report_id')
            ->where('reports.is_demo', true)
            ->whereNull('report_status_histories.from_status')
            ->whereColumn('report_status_histories.changed_by', '!=', 'reports.user_id')
            ->count();

        $this->assertSame(0, $mismatch);
    }

    public function test_demo_data_includes_previous_year_for_two_year_forecast(): void
    {
        $this->seed();

        $historyYear = now()->year - 1;
        $this->assertSame(74, Report::where('is_demo', true)->whereYear('created_at', $historyYear)->count());

        $forecast = ReportForecast::monthly(now()->year);

        $this->assertSame($historyYear, $forecast['history_year']);
        $this->assertCount(24, $forecast['actual']);
        $this->assertGreaterThan(0, $forecast['slope']);
    }

    public function test_reseeding_does_not_duplicate_students_or_reports_and_keeps_real_reports(): void
    {
        $this->seed();

        $owner = User::factory()->create(['role' => 'mahasiswa']);
        $real = Report::create([
            'user_id' => $owner->id,
            'room_id' => Room::firstOrFail()->id,
            'category_id' => Category::firstOrFail()->id,
            'description' => 'Laporan pengguna asli tidak boleh dipindahkan.',
            'status' => 'reported',
        ]);

        $this->seed();

        $this->assertSame(4, User::where('role', 'mahasiswa')->count());
        $this->assertSame(194, Report::where('is_demo', true)->count());
        $this->assertSame($owner->id, $real->fresh()->user_id);
        $this->assertFalse($real->fresh()->is_demo);
    }
}
