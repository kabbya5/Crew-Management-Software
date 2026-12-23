```blade
@extends('layouts.admin')

@section('content')
    <div id="page">

        {{-- Page Header --}}
        <div class="head">
            <div>
                <div class="eyebrow">01 / Payroll dashboard</div>
                <h1>Payroll Overview</h1>
            </div>

            <div class="actions">
                <a href="{{route('admin.payrolls.vessel.summary')}}" class="btn primary">
                    Ship-wise Payroll
                </a>
            </div>
        </div>

        {{-- Notice --}}
        <div class="notice warn">
            <b>DEMO</b>
            All vessel, crew, amounts and approvals shown are fictional.
            No bank transfer or live confirmation occurs.
            Status values are demonstration records.
        </div>

        {{-- Month & Year Filter --}}
        <form action="{{ route('admin.payrolls.index') }}" method="GET" class="filterbar">

            <label>
                Payroll Month
                <select id="payMonth" name="month">
                    @for ($month = 1; $month <= 12; $month++)
                        <option value="{{ $month }}"
                            {{ $month == $selected_month ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $month, 1)) }}
                        </option>
                    @endfor
                </select>
            </label>

            <label>
                Payroll Year
                <select id="payYear" name="year">
                    @for ($year = now()->year - 2; $year <= now()->year + 2; $year++)
                        <option value="{{ $year }}"
                            {{ $year == $selected_year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endfor
                </select>
            </label>

            <button class="btn" type="submit">
                Search
            </button>

        </form>

        {{-- Payroll Summary --}}
        <div class="grid four">

            {{-- Monthly Net Payroll --}}
            <a href="{{ route('admin.payrolls.fleet.summary', [
                'month' => $selected_month,
                'year' => $selected_year
            ]) }}" class="card kpi click">

                <span class="k-title">Monthly net payroll</span>

                <b>
                    USD {{ number_format($salaries->sum('net_salary'), 2) }}
                </b>

                <span class="foot">Calculated • USD</span>
            </a>

            {{-- Confirmed Payments --}}
            <button class="card kpi click">

                <span class="k-title">Confirmed payments</span>

                <b>
                    USD {{ number_format(
                        $salaries->where('status', 'confirm')->sum('net_salary'),
                        2
                    ) }}
                </b>

                <span class="foot">Marked confirmed • USD</span>

            </button>

            {{-- Outstanding Payments --}}
            <button class="card kpi click">

                <span class="k-title">Unconfirmed / outstanding</span>

                <b>
                    USD {{ number_format(
                        $salaries->whereIn('status', [
                            'draft',
                            'submitted',
                            'approved',
                            'dispatched'
                        ])->sum('net_salary'),
                        2
                    ) }}
                </b>

                <span class="foot">Includes draft &amp; pending • USD</span>

            </button>

            {{-- Vessels With Payroll --}}
            <button class="card kpi click" onclick="go('ship')">

                <span class="k-title">Vessels with payroll</span>

                <b>
                    {{ $vesselSalaries->count() }}
                </b>

                <span class="foot">Open ship-wise register</span>

            </button>

        </div>

        {{-- Vessel & Approval Summary --}}
        <div class="grid">

            {{-- Ship-wise Net Payroll --}}
            <div class="card">

                <h2>Ship-wise Net Payroll</h2>

                @forelse($vesselSalaries as $item)

                    <div class="barrow">

                        <div class="row">

                            <button class="btn link">
                                {{ $item['vessel']->name ?? 'Unknown Vessel' }}
                            </button>

                            <b>
                                USD {{ number_format($item['total_salary'], 2) }}
                            </b>

                        </div>

                        <div class="bar">
                            <span style="width: {{ $salaries->sum('net_salary') > 0
                                ? ($item['total_salary'] / $salaries->sum('net_salary')) * 100
                                : 0 }}%">
                            </span>
                        </div>

                        <small>
                            {{ $item['total_records'] }} salary records
                            • {{ $item['confirmed_records'] }} confirmed
                        </small>

                    </div>

                @empty

                    <p class="muted">
                        No vessel payroll records found for this month.
                    </p>

                @endforelse

            </div>

            {{-- Approval & Dispatch Queue --}}
            <div class="card">

                <h2>Approval &amp; Dispatch Queue</h2>

                <div class="grid" style="gap:7px">

                    <div class="statline">
                        <span>
                            <span class="tag warn">Draft</span>
                        </span>

                        <a href="{{route('admin.payrolls.lists', ['status' =>'draft'])}}" class="btn link">
                            {{ $statusCounts['draft'] }} records →
                        </a>
                    </div>

                    <div class="statline">
                        <span>
                            <span class="tag warn">Authorized </span>
                        </span>

                        <a href="{{route('admin.payrolls.lists', ['status' =>'authorized'])}}" class="btn link">
                            {{ $statusCounts['authorized'] }} records →
                        </a>
                    </div>

                    <div class="statline">
                        <span>
                            <span class="tag good">Approved</span>
                        </span>

                        <a href="{{route('admin.payrolls.lists', ['status' =>'approved'])}}" class="btn link">
                            {{ $statusCounts['approved'] }} records →
                        </a>
                    </div>

                    <div class="statline">
                        <span>
                            <span class="tag blue">Dispatched</span>
                        </span>

                        <a href="{{route('admin.payrolls.lists', ['status' =>'dispatched'])}}" class="btn link">
                            {{ $statusCounts['dispatched'] }} records →
                        </a>
                    </div>

                    <div class="statline">
                        <span>
                            <span class="tag good">Confirmed</span>
                        </span>

                        <a href="{{route('admin.payrolls.lists', ['status' =>'confirmed'])}}" class="btn link">
                            {{ $statusCounts['confirmed'] }} records →
                        </a>
                    </div>

                </div>

                <div class="notice" style="margin:15px 0 0">
                    Approve ≠ Dispatch ≠ Payment confirmed.
                    Each is a separate financial control.
                </div>

            </div>

        </div>

        {{-- Daily Staff Workflow --}}
        <div class="card">

            <h2>Daily Staff Workflow</h2>

            <div class="flowchart">
                <span>Contract &amp; Onboard</span>
                <i>→</i>
                <span>Ship Month Payroll</span>
                <i>→</i>
                <span>Individual Salary Check</span>
                <i>→</i>
                <span>Approval</span>
                <i>→</i>
                <span>Dispatch &amp; Proof</span>
                <i>→</i>
                <span>Confirmation</span>
            </div>

        </div>

        {{-- Footer --}}
        <div class="footer">
            MARITIME HRMS • Payroll Developer Prototype v2.0
            • Fictional local data • No live login, cloud sync, or bank transfer.
        </div>

    </div>
@endsection
