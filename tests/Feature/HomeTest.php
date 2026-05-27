<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('home'))->assertRedirect(route('login'));
    }

    public function test_dashboard_shows_indicators_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        $active = Employee::factory()->count(3)->create();
        Employee::factory()->inactive()->count(2)->create();

        TimeEntry::factory()->count(2)->create([
            'employee_id' => $active->first()->id,
            'date' => now()->toDateString(),
        ]);

        TimeEntry::factory()->create([
            'employee_id' => $active->first()->id,
            'date' => now()->startOfMonth()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertViewIs('home');
        $response->assertViewHas('activeEmployees', 3);
        $response->assertViewHas('totalEmployees', 5);
        $response->assertViewHas('entriesToday', 2);
        $response->assertViewHas('entriesThisMonth', 3);
        $response->assertViewHas('recentEntries', fn ($entries) => $entries->count() === 3);
    }

    public function test_dashboard_limits_recent_entries_to_five(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();

        TimeEntry::factory()->count(8)->create(['employee_id' => $employee->id]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertViewHas('recentEntries', fn ($entries) => $entries->count() === 5);
    }
}
