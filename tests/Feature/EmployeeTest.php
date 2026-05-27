<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_employees_index(): void
    {
        $this->get(route('employees.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_sees_employees_index(): void
    {
        $user = User::factory()->create();
        Employee::factory()->count(2)->create();

        $response = $this->actingAs($user)->get(route('employees.index'));

        $response->assertOk();
        $response->assertViewIs('employees.index');
        $response->assertViewHas('employees', fn ($paginator) => $paginator->total() === 2);
    }

    public function test_ajax_request_returns_table_partial(): void
    {
        $user = User::factory()->create();
        Employee::factory()->create(['name' => 'Maria Joaquina']);

        $response = $this->actingAs($user)
            ->get(route('employees.index'), ['X-Requested-With' => 'XMLHttpRequest']);

        $response->assertOk();
        $response->assertViewIs('employees._table');
        $response->assertSee('Maria Joaquina');
    }

    public function test_create_form_is_accessible(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('employees.create'));

        $response->assertOk();
        $response->assertViewIs('employees.create');
    }

    public function test_user_can_create_employee_with_valid_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('employees.store'), [
            'name' => 'José Silva',
            'email' => 'jose@example.com',
            'document' => '529.982.247-25',
            'position' => 'Analista',
            'active' => '1',
        ]);

        $response->assertRedirect(route('employees.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('employees', [
            'name' => 'José Silva',
            'email' => 'jose@example.com',
            'document' => '529.982.247-25',
            'active' => true,
        ]);
    }

    public function test_create_employee_with_optional_fields_missing(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('employees.store'), [
            'name' => 'Sem Documento',
        ]);

        $response->assertRedirect(route('employees.index'));
        $this->assertDatabaseHas('employees', [
            'name' => 'Sem Documento',
            'email' => null,
            'document' => null,
            'active' => false,
        ]);
    }

    public function test_store_requires_name(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('employees.store'), [
            'email' => 'sem-nome@example.com',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_store_rejects_invalid_cpf(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('employees.store'), [
            'name' => 'CPF Inválido',
            'document' => '111.111.111-11',
        ]);

        $response->assertSessionHasErrors('document');
    }

    public function test_store_rejects_duplicate_email(): void
    {
        $user = User::factory()->create();
        Employee::factory()->create(['email' => 'duplicado@example.com']);

        $response = $this->actingAs($user)->post(route('employees.store'), [
            'name' => 'Outro',
            'email' => 'duplicado@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_store_rejects_duplicate_document(): void
    {
        $user = User::factory()->create();
        Employee::factory()->create(['document' => '529.982.247-25']);

        $response = $this->actingAs($user)->post(route('employees.store'), [
            'name' => 'Outro',
            'document' => '529.982.247-25',
        ]);

        $response->assertSessionHasErrors('document');
    }

    public function test_ajax_store_returns_json_response(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson(route('employees.store'), [
                'name' => 'Via AJAX',
                'active' => '1',
            ]);

        $response->assertOk();
        $response->assertJsonStructure(['status', 'redirect', 'data']);
    }

    public function test_edit_form_is_accessible(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();

        $response = $this->actingAs($user)->get(route('employees.edit', $employee));

        $response->assertOk();
        $response->assertViewIs('employees.edit');
        $response->assertViewHas('employee', fn (Employee $e) => $e->is($employee));
    }

    public function test_user_can_update_employee(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create(['name' => 'Antigo']);

        $response = $this->actingAs($user)->put(route('employees.update', $employee), [
            'name' => 'Atualizado',
            'email' => $employee->email,
            'document' => $employee->document,
            'active' => '1',
        ]);

        $response->assertRedirect(route('employees.index'));
        $this->assertSame('Atualizado', $employee->fresh()->name);
    }

    public function test_update_allows_keeping_same_email_and_document(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create([
            'email' => 'mesmo@example.com',
            'document' => '529.982.247-25',
        ]);

        $response = $this->actingAs($user)->put(route('employees.update', $employee), [
            'name' => 'Novo Nome',
            'email' => 'mesmo@example.com',
            'document' => '529.982.247-25',
            'active' => '1',
        ]);

        $response->assertRedirect(route('employees.index'));
        $response->assertSessionHasNoErrors();
    }

    public function test_update_blocks_email_already_taken_by_other(): void
    {
        $user = User::factory()->create();
        Employee::factory()->create(['email' => 'ocupado@example.com']);
        $employee = Employee::factory()->create(['email' => 'meu@example.com']);

        $response = $this->actingAs($user)->put(route('employees.update', $employee), [
            'name' => $employee->name,
            'email' => 'ocupado@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_destroy_deletes_employee_and_cascades_time_entries(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();
        $entry = TimeEntry::factory()->create(['employee_id' => $employee->id]);

        $response = $this->actingAs($user)->delete(route('employees.destroy', $employee));

        $response->assertRedirect(route('employees.index'));
        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
        $this->assertDatabaseMissing('time_entries', ['id' => $entry->id]);
    }

    public function test_ajax_destroy_returns_json_response(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();

        $response = $this->actingAs($user)
            ->deleteJson(route('employees.destroy', $employee));

        $response->assertOk();
        $response->assertJsonStructure(['status', 'redirect']);
        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }
}
