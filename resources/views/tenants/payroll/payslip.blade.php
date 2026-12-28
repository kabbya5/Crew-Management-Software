<!doctype html><html><head><meta charset="utf-8"><style>body{font:12px DejaVu Sans,sans-serif;color:#18374b}h1{font-size:22px;color:#0b3552}table{border-collapse:collapse;width:100%}td,th{padding:10px;border-bottom:1px solid #e3eaee}th{text-align:left;background:#eaf3f5}.total{font-weight:bold;background:#ecf9f6}.footer{margin-top:32px;color:#738592}</style></head><body>
<h1>{{ $organization }}</h1><p>MARITIME HRMS — INDIVIDUAL CREW PAYSLIP</p>
<p><strong>Employee / Crew:</strong> {{ $row->crew?->full_name }} ({{ $row->crew?->crew_id }})<br>
<strong>Vessel:</strong> {{ $row->vessel?->name??$row->vacancy?->vessel }}<br>
<strong>Payroll Period:</strong> {{ $row->month }}/{{ $row->year }} &nbsp; <strong>Currency:</strong> {{ $row->currency }}<br>
<strong>Status:</strong> {{ strtoupper($row->status) }}</p>
<table><thead><tr><th>Component</th><th>Amount</th></tr></thead><tbody>
@foreach(['Basic Salary'=>'basic_salary','Allowance'=>'allowance','Overtime'=>'overtime','Bonus'=>'bonus','Deductions'=>'deduction','Advance Recovery'=>'advance_deduction'] as $label=>$key)
<tr><td>{{ $label }}</td><td>{{ number_format($row->{$key},2) }}</td></tr>@endforeach
<tr class="total"><td>Net Salary</td><td>{{ number_format($row->net_salary,2) }}</td></tr>
<tr><td>Recorded Paid Amount</td><td>{{ number_format($row->paid_amount,2) }}</td></tr>
<tr><td>Outstanding</td><td>{{ number_format($row->net_salary-$row->paid_amount,2) }}</td></tr>
</tbody></table>
<p>Dispatch Reference: {{ $row->dispatch_reference?:'Not dispatched' }}<br>Bank Payment Reference: {{ $row->payment_reference?:'Not confirmed' }}</p>
<p class="footer">Generated from authorized organization payroll records. Dispatch does not itself confirm bank payment.</p>
</body></html>
