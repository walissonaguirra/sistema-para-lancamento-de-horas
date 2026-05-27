<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_reports(): void
    {
        $this->get(route('reports.index'))->assertRedirect(route('login'));
    }

    public function test_index_renders_with_default_filters(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();

        TimeEntry::factory()->create([
            'employee_id' => $employee->id,
            'date' => now()->startOfMonth()->addDays(2)->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('reports.index'));

        $response->assertOk();
        $response->assertViewIs('reports.index');
        $response->assertViewHas('filters', function (array $filters) {
            return $filters['sort'] === 'date'
                && $filters['direction'] === 'desc'
                && $filters['employee_id'] === null
                && $filters['start'] === now()->startOfMonth()->toDateString()
                && $filters['end'] === now()->endOfMonth()->toDateString();
        });
    }

    public function test_index_filters_by_employee_and_date_range(): void
    {
        $user = User::factory()->create();
        $alvo = Employee::factory()->create();
        $outro = Employee::factory()->create();

        TimeEntry::factory()->create([
            'employee_id' => $alvo->id,
            'date' => '2026-04-15',
        ]);
        TimeEntry::factory()->create([
            'employee_id' => $alvo->id,
            'date' => '2026-05-15',
        ]);
        TimeEntry::factory()->create([
            'employee_id' => $outro->id,
            'date' => '2026-05-15',
        ]);

        $response = $this->actingAs($user)->get(route('reports.index', [
            'employee_id' => $alvo->id,
            'start' => '2026-05-01',
            'end' => '2026-05-31',
        ]));

        $response->assertOk();
        $response->assertViewHas('timeEntries', fn ($paginator) => $paginator->total() === 1);
    }

    public function test_ajax_request_returns_table_partial(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();
        TimeEntry::factory()->create([
            'employee_id' => $employee->id,
            'date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)
            ->get(route('reports.index'), ['X-Requested-With' => 'XMLHttpRequest']);

        $response->assertOk();
        $response->assertViewIs('reports._table');
    }

    public function test_index_normalizes_invalid_sort_and_direction(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('reports.index', [
            'sort' => 'invalid',
            'direction' => 'lateral',
        ]));

        $response->assertOk();
        $response->assertViewHas('filters', function (array $filters) {
            return $filters['sort'] === 'date' && $filters['direction'] === 'desc';
        });
    }

    public function test_index_accepts_sort_by_name_and_asc_direction(): void
    {
        $user = User::factory()->create();
        $alfa = Employee::factory()->create(['name' => 'Alfa']);
        $beta = Employee::factory()->create(['name' => 'Beta']);

        TimeEntry::factory()->create([
            'employee_id' => $beta->id,
            'date' => now()->toDateString(),
        ]);
        TimeEntry::factory()->create([
            'employee_id' => $alfa->id,
            'date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('reports.index', [
            'sort' => 'name',
            'direction' => 'asc',
        ]));

        $response->assertOk();
        $response->assertViewHas('filters', function (array $filters) {
            return $filters['sort'] === 'name' && $filters['direction'] === 'asc';
        });
        $response->assertViewHas('timeEntries', function ($paginator) use ($alfa) {
            return $paginator->items()[0]->employee_id === $alfa->id;
        });
    }

    public function test_export_xlsx_returns_downloadable_file(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();

        TimeEntry::factory()->create([
            'employee_id' => $employee->id,
            'date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('reports.export.xlsx'));

        $response->assertOk();
        $this->assertStringContainsString('attachment', $response->headers->get('content-disposition'));
        $this->assertStringContainsString('relatorio-pontos-', $response->headers->get('content-disposition'));
    }

    public function test_export_pdf_returns_downloadable_file(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();

        TimeEntry::factory()->create([
            'employee_id' => $employee->id,
            'date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('reports.export.pdf'));

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('content-type'));
        $this->assertStringContainsString('relatorio-pontos-', $response->headers->get('content-disposition'));
    }
}
