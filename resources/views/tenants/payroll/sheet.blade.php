<!doctype html><html><head><meta charset="utf-8"><style>body{font:11px DejaVu Sans,sans-serif;color:#11374a}h1{font-size:19px}table{border-collapse:collapse;width:100%}th,td{padding:7px;border:1px solid #dfe6eb}th{background:#e7f3f5;text-align:left}</style></head><body>
<h1>{{ $organization }} — Vessel Salary Sheet</h1><p>Payroll Period: {{ $month }}/{{ $year }}</p>
<table><thead><tr><th>Crew ID</th><th>Name</th><th>Vessel</th><th>Currency</th><th>Basic</th><th>Net</th><th>Paid</th><th>Status</th></tr></thead><tbody>
@forelse($rows as $s)<tr><td>{{ $s->crew?->crew_id }}</td><td>{{ $s->crew?->full_name }}</td><td>{{ $s->vessel?->name??$s->vacancy?->vessel }}</td><td>{{ $s->currency }}</td><td>{{ number_format($s->basic_salary,2) }}</td><td>{{ number_format($s->net_salary,2) }}</td><td>{{ number_format($s->paid_amount,2) }}</td><td>{{ $s->status }}</td></tr>
@empty<tr><td colspan="8">No payroll records.</td></tr>@endforelse
</tbody></table><p>Currency totals must be considered separately; never sum different currencies without conversion policy.</p>
</body></html>
