<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimeEntryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_index(): void
    {
        $this->get(route('time-entries.index'))->assertRedirect(route('login'));
    }

    public function test_index_lists_entries(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();
        TimeEntry::factory()->count(3)->create(['employee_id' => $employee->id]);

        $response = $this->actingAs($user)->get(route('time-entries.index'));

        $response->assertOk();
        $response->assertViewIs('time-entries.index');
        $response->assertViewHas('timeEntries', fn ($paginator) => $paginator->total() === 3);
    }

    public function test_index_filters_by_employee(): void
    {
        $user = User::factory()->create();
        $alvo = Employee::factory()->create();
        $outro = Employee::factory()->create();

        TimeEntry::factory()->count(2)->create(['employee_id' => $alvo->id]);
        TimeEntry::factory()->count(3)->create(['employee_id' => $outro->id]);

        $response = $this->actingAs($user)->get(route('time-entries.index', ['employee_id' => $alvo->id]));

        $response->assertOk();
        $response->assertViewHas('timeEntries', fn ($paginator) => $paginator->total() === 2);
        $response->assertViewHas('employeeId', (string) $alvo->id);
    }

    public function test_ajax_request_returns_table_partial(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();
        TimeEntry::factory()->create(['employee_id' => $employee->id]);

        $response = $this->actingAs($user)
            ->get(route('time-entries.index'), ['X-Requested-With' => 'XMLHttpRequest']);

        $response->assertOk();
        $response->assertViewIs('time-entries._table');
    }

    public function test_create_form_only_lists_active_employees(): void
    {
        $user = User::factory()->create();
        $ativo = Employee::factory()->create(['name' => 'Ativo']);
        $inativo = Employee::factory()->inactive()->create(['name' => 'Inativo']);

        $response = $this->actingAs($user)->get(route('time-entries.create'));

        $response->assertOk();
        $response->assertViewIs('time-entries.create');
        $response->assertViewHas('employees', function ($employees) use ($ativo, $inativo) {
            return $employees->contains('id', $ativo->id)
                && ! $employees->contains('id', $inativo->id);
        });
    }

    public function test_user_can_create_time_entry(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();

        $response = $this->actingAs($user)->post(route('time-entries.store'), [
            'employee_id' => $employee->id,
            'date' => '2026-05-27',
            'clock_in' => '08:00',
            'clock_out' => '17:00',
            'notes' => 'Jornada padrão',
        ]);

        $response->assertRedirect(route('time-entries.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('time_entries', [
            'employee_id' => $employee->id,
            'notes' => 'Jornada padrão',
        ]);

        $stored = TimeEntry::firstWhere('employee_id', $employee->id);
        $this->assertSame('2026-05-27', $stored->date->toDateString());
    }

    public function test_user_can_create_time_entry_without_clock_out(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();

        $response = $this->actingAs($user)->post(route('time-entries.store'), [
            'employee_id' => $employee->id,
            'date' => '2026-05-27',
            'clock_in' => '08:00',
        ]);

        $response->assertRedirect(route('time-entries.index'));
        $this->assertDatabaseHas('time_entries', [
            'employee_id' => $employee->id,
            'clock_out' => null,
        ]);

        $stored = TimeEntry::firstWhere('employee_id', $employee->id);
        $this->assertStringStartsWith('08:00', $stored->clock_in);
    }

    public function test_store_requires_employee_id(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('time-entries.store'), [
            'date' => '2026-05-27',
            'clock_in' => '08:00',
        ]);

        $response->assertSessionHasErrors('employee_id');
    }

    public function test_store_rejects_inexistent_employee(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('time-entries.store'), [
            'employee_id' => 999999,
            'date' => '2026-05-27',
            'clock_in' => '08:00',
        ]);

        $response->assertSessionHasErrors('employee_id');
    }

    public function test_store_rejects_invalid_time_format(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();

        $response = $this->actingAs($user)->post(route('time-entries.store'), [
            'employee_id' => $employee->id,
            'date' => '2026-05-27',
            'clock_in' => '8h00',
        ]);

        $response->assertSessionHasErrors('clock_in');
    }

    public function test_store_rejects_clock_out_before_clock_in(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();

        $response = $this->actingAs($user)->post(route('time-entries.store'), [
            'employee_id' => $employee->id,
            'date' => '2026-05-27',
            'clock_in' => '17:00',
            'clock_out' => '08:00',
        ]);

        $response->assertSessionHasErrors('clock_out');
    }

    public function test_edit_form_loads(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();
        $entry = TimeEntry::factory()->create(['employee_id' => $employee->id]);

        $response = $this->actingAs($user)->get(route('time-entries.edit', $entry));

        $response->assertOk();
        $response->assertViewIs('time-entries.edit');
        $response->assertViewHas('timeEntry', fn (TimeEntry $e) => $e->is($entry));
    }

    public function test_user_can_update_time_entry(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();
        $entry = TimeEntry::factory()->create([
            'employee_id' => $employee->id,
            'notes' => null,
        ]);

        $response = $this->actingAs($user)->put(route('time-entries.update', $entry), [
            'employee_id' => $employee->id,
            'date' => '2026-05-27',
            'clock_in' => '09:00',
            'clock_out' => '18:00',
            'notes' => 'Atualizado',
        ]);

        $response->assertRedirect(route('time-entries.index'));
        $this->assertSame('Atualizado', $entry->fresh()->notes);
    }

    public function test_destroy_removes_time_entry(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();
        $entry = TimeEntry::factory()->create(['employee_id' => $employee->id]);

        $response = $this->actingAs($user)->delete(route('time-entries.destroy', $entry));

        $response->assertRedirect(route('time-entries.index'));
        $this->assertDatabaseMissing('time_entries', ['id' => $entry->id]);
    }

    public function test_ajax_store_returns_json(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();

        $response = $this->actingAs($user)->postJson(route('time-entries.store'), [
            'employee_id' => $employee->id,
            'date' => '2026-05-27',
            'clock_in' => '08:00',
        ]);

        $response->assertOk();
        $response->assertJsonStructure(['status', 'redirect']);
    }

    public function test_worked_hours_accessor_handles_overnight_shift(): void
    {
        $employee = Employee::factory()->create();
        $entry = TimeEntry::factory()->create([
            'employee_id' => $employee->id,
            'date' => '2026-05-27',
            'clock_in' => '22:00',
            'clock_out' => '06:00',
        ]);

        $this->assertSame(8.0, $entry->worked_hours);
    }

    public function test_worked_hours_returns_null_without_clock_out(): void
    {
        $employee = Employee::factory()->create();
        $entry = TimeEntry::factory()->withoutClockOut()->create([
            'employee_id' => $employee->id,
        ]);

        $this->assertNull($entry->worked_hours);
    }
}
