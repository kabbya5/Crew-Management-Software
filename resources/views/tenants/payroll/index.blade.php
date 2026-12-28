@extends('layouts.tenant')
@section('workspace-title','Individual, Ship-wise & Fleet Payroll')
@section('content')
<div class="tenant-page-heading"><div><div class="tenant-eyebrow">SALARY OPERATIONS</div><h1>Payroll &amp; Dispatch</h1><p>Individual payroll, vessel-wise salary sheet, fleet summary and separate dispatch/payment confirmation.</p></div></div>
<x-frontend.panel title="Payroll Period & Exports">
<form method="get" class="tenant-filters"><label>Month<input name="month" type="number" min="1" max="12" value="{{ $month }}"></label><label>Year<input name="year" type="number" min="2000" max="2100" value="{{ $year }}"></label><button class="tenant-button">View Month</button></form>
<form method="get" action="{{ route($tenantRole.'.payroll.export') }}" class="tenant-filters"><input type="hidden" name="month" value="{{ $month }}"><input type="hidden" name="year" value="{{ $year }}"><select name="format"><option value="xlsx">Excel XLSX</option><option value="pdf">PDF Salary Sheet</option></select><button class="tenant-button tenant-button--primary">Export Selected Month</button></form>
</x-frontend.panel>
<div class="tenant-metrics">
 @forelse($summary as $s)<x-frontend.metric-card :label="'Net Payroll · '.$s->currency" :value="number_format($s->net,2)" icon="＄" /><x-frontend.metric-card :label="'Confirmed Paid · '.$s->currency" :value="number_format($s->paid,2)" icon="✓" tone="blue" /><x-frontend.metric-card :label="'Outstanding · '.$s->currency" :value="number_format($s->net-$s->paid,2)" icon="◷" tone="gold" />
 @empty<x-frontend.metric-card label="Payroll Records" value="0" icon="▤" />@endforelse
</div>
<x-frontend.panel title="Generate Individual Crew Payroll Draft" subtitle="Based on an active company-linked contract">
<form method="post" action="{{ route($tenantRole.'.payroll.store') }}" class="tenant-entry-form tenant-form-grid">@csrf
<label>Active Contract<select name="contract_id" required><option value="">Select Contract</option>@foreach($contracts as $c)<option value="{{ $c->id }}">{{ $c->crew?->full_name }} — {{ $c->vessel_name }}</option>@endforeach</select></label>
<label>Month<input name="month" type="number" min="1" max="12" value="{{ $month }}" required></label>
<label>Year<input name="year" type="number" min="2000" max="2100" value="{{ $year }}" required></label>
<button class="tenant-button tenant-button--primary">Generate Salary Draft</button>
</form>
</x-frontend.panel>
<x-frontend.panel title="Ship-wise Payroll Summary">
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Vessel</th><th>Records</th><th>Currency</th><th>Net</th><th>Paid</th><th>Outstanding</th></tr></thead><tbody>
@forelse($vesselSummary as $name=>$s)<tr><td>{{ $name }}</td><td>{{ $s['count'] }}</td><td>{{ $s['currency'] }}</td><td>{{ number_format($s['net'],2) }}</td><td>{{ number_format($s['paid'],2) }}</td><td>{{ number_format($s['net']-$s['paid'],2) }}</td></tr>
@empty<tr><td colspan="6">No payroll for this period.</td></tr>@endforelse
</tbody></table></div>
</x-frontend.panel>
<x-frontend.panel title="Individual Crew Payroll & Approval">
<div class="tenant-table-scroll"><table class="tenant-table"><thead><tr><th>Crew / Vessel</th><th>Basic</th><th>Net</th><th>Paid</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($rows as $s)<tr><td>{{ $s->crew?->full_name }}<small>{{ $s->vessel?->name??$s->vacancy?->vessel }}</small></td><td>{{ $s->currency }} {{ number_format($s->basic_salary,2) }}</td><td>{{ number_format($s->net_salary,2) }}</td><td>{{ number_format($s->paid_amount,2) }}</td><td>{{ ucfirst($s->status) }}</td><td>
<a class="tenant-button" href="{{ route($tenantRole.'.payroll.payslip',$s->id) }}">Payslip PDF</a>
<form method="post" action="{{ route($tenantRole.'.payroll.transition',$s->id) }}" class="tenant-inline-edit">@csrf
 <label>Action<select name="action"><option value="update">Update Draft</option><option value="approve">Approve</option><option value="authorize">Authorize</option><option value="dispatch">Dispatch</option><option value="confirm">Confirm Payment</option></select></label>
 <label>Allowance<input name="allowance" type="number" step="0.01" min="0" value="{{ $s->allowance }}"></label>
 <label>Overtime<input name="overtime" type="number" step="0.01" min="0" value="{{ $s->overtime }}"></label>
 <label>Bonus<input name="bonus" type="number" step="0.01" min="0" value="{{ $s->bonus }}"></label>
 <label>Deductions<input name="deduction" type="number" step="0.01" min="0" value="{{ $s->deduction }}"></label>
 <label>Advance Recovery<input name="advance_deduction" type="number" step="0.01" min="0" value="{{ $s->advance_deduction }}"></label>
 <label>Dispatch Proof Ref<input name="dispatch_reference"></label>
 <label>Bank Payment Ref<input name="payment_reference"></label>
 <label>Paid Amount<input name="paid_amount" type="number" step="0.01" min="0" value="{{ $s->net_salary }}"></label>
 <button class="tenant-button" type="submit">Save Payroll Action</button>
</form>
</td></tr>
@empty<tr><td colspan="6">No salary entries created yet.</td></tr>@endforelse
</tbody></table></div>{{ $rows->links() }}
</x-frontend.panel>
@endsection
