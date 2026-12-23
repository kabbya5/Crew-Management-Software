@extends('layouts.admin')
@section('content')
    <div id="page">
        <div class="head">
            <div>
                <div class="eyebrow">04 / Fleet financial summary</div>
                <h1>Fleet / Company Payroll</h1>
            </div>
            <div class="actions">
                <a href="{{route('admin.payrolls.export.excel',['type' => 'excel',
                'month' => $selected_month, 'year' => $selected_year])}}" 
                class="btn primary">Excel Salary Sheet
                    (.xlsx)
                </a>
                <a href="{{route('admin.payrolls.export.excel',['type' => 'pdf',
                'month' => $selected_month, 'year' => $selected_year])}}" 
                class="btn primary">Print / Save PDF</a>
            </div>
        </div>
        <div class="filterbar">
            <label>
                Payroll Month
                <select id="payMonth" onchange="setMonth()">
                    @for ($month = 1; $month <= 12; $month++)
                        <option value="{{ $month }}" {{ $month == $selected_month ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $month, 1)) }}
                        </option>
                    @endfor
                </select>
            </label>

            <label>
                Payroll Year
                <select id="payYear" onchange="setMonth()">
                    @for ($year = now()->year - 2; $year <= now()->year + 2; $year++)
                        <option value="{{ $year }}" {{ $year == $selected_year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endfor
                </select>
            </label>
        </div>

        <div class="grid four">
            @forelse($currencySummaries as $summary)
                <div class="card kpi">
                    <span class="k-title">Fleet Net ({{ $summary['currency'] }})</span>
                    <b>{{ number_format($summary['net_salary'], 2) }}</b>
                    <span class="foot">Selected period</span>
                </div>

                <div class="card kpi">
                    <span class="k-title">Paid ({{ $summary['currency'] }})</span>
                    <b>{{ number_format($summary['paid_amount'], 2) }}</b>
                    <span class="foot">Recorded payments</span>
                </div>

                <div class="card kpi">
                    <span class="k-title">Outstanding ({{ $summary['currency'] }})</span>
                    <b>{{ number_format($summary['outstanding'], 2) }}</b>
                    <span class="foot">Remaining balance</span>
                </div>
            @empty
                <div class="card kpi">
                    <span class="k-title">Fleet Net</span>
                    <b>0.00</b>
                    <span class="foot">No payroll records</span>
                </div>
            @endforelse

            <div class="card kpi">
                <span class="k-title">Payroll Rows</span>
                <b>{{ $totalPayrollRows }}</b>
                <span class="foot">Selected period</span>
            </div>
        </div>


        <div class="card">
            <h2>Fleet Vessel Summary</h2>

            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Vessel</th>
                            <th>Currency</th>
                            <th>Crew Eligible</th>
                            <th>Payroll Lines</th>
                            <th>Net Payroll</th>
                            <th>Paid</th>
                            <th>Outstanding</th>
                            <th>View</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($vesselSummaries as $vessel)
                            <tr>
                                <td>
                                    <span class="primarytext">
                                        {{ $vessel['vessel_name'] }}
                                    </span>
                                </td>

                                <td>{{ $vessel['currency'] }}</td>

                                <td>{{ $vessel['crew_count'] }}</td>

                                <td>{{ $vessel['payroll_count'] }}</td>

                                <td>
                                    <b>{{ number_format($vessel['net_salary'], 2) }}</b>
                                </td>

                                <td>{{ number_format($vessel['paid_amount'], 2) }}</td>

                                <td>{{ number_format($vessel['outstanding'], 2) }}</td>

                                <td>
                                    @if ($vessel['vessel_id'])
                                        <a href="{{ route('admin.payrolls.vessel.summary',['vessel_id' => $vessel['vessel_id']]) }}"
                                            class="btn small">
                                            Open Vessel
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    No payroll records found for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>


        <div class="card">
            <h2>Payment Status Breakdown</h2>

            @forelse($statusBreakdown as $item)
                <div class="barrow">
                    <div class="row">
                        <span>
                            <span class="tag">
                                {{ ucfirst($item['status']) }}
                            </span>
                            <small>{{ $item['currency'] }}</small>
                        </span>

                        <b>{{ number_format($item['amount'], 2) }}</b>
                    </div>

                    @php
                        $currencyTotal = $currencySummaries[$item['currency']]['net_salary'] ?? 0;

                        $percentage = $currencyTotal > 0 ? ($item['amount'] / $currencyTotal) * 100 : 0;
                    @endphp

                    <div class="bar">
                        <span style="width: {{ min(100, $percentage) }}%"></span>
                    </div>
                </div>
            @empty
                <p>No payment records available.</p>
            @endforelse
        </div>

        <div class="footer">MARITIME HRMS • Payroll Developer Prototype v2.0 • Fictional local data • No live login, cloud
            sync, or bank transfer.</div>
    </div>
@endsection

@section('js')
    <script>
        function setMonth() {
            const month = document.getElementById('payMonth').value;
            const year = document.getElementById('payYear').value;

            const url = new URL(window.location.href);

            url.searchParams.set('month', month);
            url.searchParams.set('year', year);

            window.location.href = url.toString();
        }
    </script>
@endsection
