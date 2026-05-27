<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Relatório de Pontos</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 11px; color: #1f2937; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .meta { color: #6b7280; font-size: 10px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 6px 8px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        th { background: #f3f4f6; text-transform: uppercase; font-size: 9px; color: #4b5563; }
        tr:nth-child(even) td { background: #fafafa; }
        .text-end { text-align: right; }
    </style>
</head>
<body>
    <h1>Relatório de Pontos</h1>
    <div class="meta">
        Período: {{ \Carbon\Carbon::parse($filters['start'])->format('d/m/Y') }}
        a {{ \Carbon\Carbon::parse($filters['end'])->format('d/m/Y') }}
        · Ordenação: {{ $filters['sort'] === 'name' ? 'Nome' : 'Data' }} ({{ strtoupper($filters['direction']) }})
        · Gerado em {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Colaborador</th>
                <th>Data</th>
                <th>Entrada</th>
                <th>Saída</th>
                <th class="text-end">Horas</th>
                <th>Observação</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($timeEntries as $entry)
                <tr>
                    <td>{{ $entry->employee->name }}</td>
                    <td>{{ $entry->date->format('d/m/Y') }}</td>
                    <td>{{ substr($entry->clock_in, 0, 5) }}</td>
                    <td>{{ $entry->clock_out ? substr($entry->clock_out, 0, 5) : '-' }}</td>
                    <td class="text-end">{{ $entry->worked_hours !== null ? number_format($entry->worked_hours, 2, ',', '.') : '-' }}</td>
                    <td>{{ $entry->notes ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#9ca3af; padding:20px;">Nenhum ponto encontrado no período.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
