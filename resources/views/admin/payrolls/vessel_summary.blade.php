@extends('layouts.admin')

@section('content')
    <div id="page">

        <div class="head">
            <div>
                <div class="eyebrow">02 / Vessel salary sheet</div>
                <h1>Ship-wise Payroll</h1>
            </div>
            <div class="actions">
                <a href="{{route('admin.payrolls.export.excel',['type' => 'excel',
                'vessel_id' => $selected_vessel, 'month' => $selected_month, 'year' => $selected_year])}}" 
                class="btn primary">Excel Salary Sheet
                    (.xlsx)
                </a>
                <a href="{{route('admin.payrolls.export.excel',['type' => 'pdf',
                'vessel_id' => $selected_vessel, 'month' => $selected_month, 'year' => $selected_year])}}" 
                class="btn primary">Print / Save PDF</a>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.payrolls.vessel.summary') }}" class="filterbar">

            <label>
                Vessel
                <select name="vessel_id" id="vesselSelect" onchange="this.form.submit()">
                    @foreach ($vessels as $vessel)
                        <option value="{{ $vessel->id }}" {{ $selected_vessel == $vessel->id ? 'selected' : '' }}>
                            {{ $vessel->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Payroll Month
                <select name="month" id="payMonth" onchange="this.form.submit()">
                    @for ($month = 1; $month <= 12; $month++)
                        <option value="{{ $month }}" {{ $selected_month == $month ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $month, 1)) }}
                        </option>
                    @endfor
                </select>
            </label>

            <label>
                Payroll Year
                <select name="year" id="payYear" onchange="this.form.submit()">
                    @for ($year = now()->year - 2; $year <= now()->year + 2; $year++)
                        <option value="{{ $year }}" {{ $selected_year == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endfor
                </select>
            </label>

            <button type="submit" class="btn">Filter</button>

        </form>

        @php
            $selectedVessel = $vessels->firstWhere('id', $selected_vessel);
        @endphp

        <div class="card">

            <div class="row">
                <div>
                    <h2 style="margin:0">
                        {{ $selectedVessel?->name ?? 'Select Vessel' }}
                    </h2>

                    <small>
                        Payroll
                        {{ date('F', mktime(0, 0, 0, $selected_month, 1)) }}
                        {{ $selected_year }}
                    </small>
                </div>

                <span class="tag">
                    {{ $salaries->count() }} payroll record(s)
                </span>
            </div>

            {{-- KPI Cards --}}
            <div class="grid four" style="margin-top:19px">

                <div class="card kpi">
                    <span class="k-title">Crew on payroll</span>
                    <b>{{ $salaries->pluck('crew_id')->unique()->count() }}</b>
                    <span class="foot">Selected period</span>
                </div>

                @foreach ($currencySummaries as $summary)
                    <div class="card kpi">
                        <span class="k-title">
                            Total Net ({{ $summary['currency'] }})
                        </span>
                        <b>{{ number_format($summary['net_salary'], 2) }}</b>
                        <span class="foot">Current calculated net</span>
                    </div>

                    <div class="card kpi">
                        <span class="k-title">
                            Paid ({{ $summary['currency'] }})
                        </span>
                        <b>{{ number_format($summary['paid_amount'], 2) }}</b>
                        <span class="foot">Recorded payments</span>
                    </div>

                    <div class="card kpi">
                        <span class="k-title">
                            Outstanding ({{ $summary['currency'] }})
                        </span>
                        <b>{{ number_format($summary['outstanding'], 2) }}</b>
                        <span class="foot">Remaining balance</span>
                    </div>
                @endforeach

            </div>

            {{-- Salary Register --}}
            <h3>Vessel Salary Register</h3>

            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Crew / Rank</th>
                            <th>Basic Salary</th>
                            <th>Allowance + Bonus + OT</th>
                            <th>Deduction</th>
                            <th>Net Salary</th>
                            <th>Paid</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($salaries as $salary)
                            @php
                                $crew = $salary->crew;

                                $outstanding = max(0, $salary->net_salary - $salary->paid_amount);

                                $statusClass = match ($salary->status) {
                                    'paid' => 'good',
                                    'partial' => 'blue',
                                    'approved' => 'good',
                                    'cancelled' => 'warn',
                                    default => 'warn',
                                };
                            @endphp

                            <tr>
                                <td>
                                    <span class="primarytext">
                                        {{ $crew?->full_name }}
                                    </span>
                                    <small>
                                        {{ $crew->crew_id }}
                                        @if ($crew?->rank)
                                            • {{ $crew->rank->name }}
                                        @endif
                                    </small>
                                </td>

                                <td>
                                    {{ number_format($salary->basic_salary, 2) }}
                                </td>

                                <td>
                                    {{ number_format($salary->allowance + $salary->bonus + $salary->overtime, 2) }}
                                </td>

                                <td>
                                    {{ number_format($salary->deduction + $salary->advance_deduction, 2) }}
                                </td>

                                <td>
                                    <b>{{ number_format($salary->net_salary, 2) }}</b>
                                </td>

                                <td>
                                    {{ number_format($salary->paid_amount, 2) }}
                                </td>

                                <td>
                                    <span class="tag {{ $statusClass }}">
                                        {{ ucfirst($salary->status) }}
                                    </span>
                                </td>

                                <td>
                                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('payrolls.create'))
                                        <button type="button" data-salary='@json($salary)'
                                            data-url="{{ route('admin.payrolls.update', $salary->id) }}"
                                            class="btn small modal-btn payroll-edit" data-target=".payrol-modal">
                                            Open →
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                        @foreach ($applications as $application)
                            <td>
                                <span class="primarytext">
                                    {{ $application->crew->full_name }}
                                </span>
                                <small>
                                    {{ $application->crew->crew_id }}
                                    @if ($application->crew->rank)
                                        • {{ $application->crew->rank->name }}
                                    @endif
                                </small>
                            </td>

                            <td>
                                USD {{ $application->salary }}
                            </td>
                            <td>
                                USD 0.00
                            </td>
                            <td>
                                USD 0.00
                            </td>
                            <td>
                                USD 0.00
                            </td>
                            <td>
                                USD 0.00
                            </td>
                            <td>
                                USD 0.00
                            </td>
                            <td style="white-space: nowrap;">
                                <div class="actions" style="display: flex; gap: 6px; align-items: center;">

                                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('payrolls.create'))
                                        <a href="{{ route('admin.payrolls.submited', [$application->id, 'month' => $selected_month, 'year' => $selected_year]) }}"
                                            class="btn good">
                                            Submit
                                        </a>
                                    @endif

                                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('payrolls.complete_contact'))
                                        <a href="{{ route('admin.payrolls.completed', $application->id) }}"
                                            class="btn danger"
                                            onclick="return confirm('Are you sure you want to mark this contact as completed?');">
                                            Completed Contact
                                        </a>
                                    @endif

                                </div>
                            </td>
                        @endforeach

                    </tbody>

                    @if ($salaries->isNotEmpty())
                        <tfoot>
                            <tr>
                                <td colspan="4">VESSEL TOTAL · 2026-11 · {{ $salaries->count() }} payroll lines</td>

                                <td colspan="2">
                                    @foreach ($currencySummaries as $summary)
                                        <div>
                                            {{ $summary['currency'] }}
                                            {{ number_format($summary['net_salary'], 2) }}
                                        </div>
                                    @endforeach
                                </td>

                                <td colspan="2">
                                    @foreach ($currencySummaries as $summary)
                                        <div>
                                            Confirmed USD {{ number_format($summary['paid_amount'], 2) }}
                                        </div>
                                    @endforeach
                                </td>
                            </tr>
                        </tfoot>
                    @endif

                </table>
            </div>

            <div class="tableinfo">
                * All amounts are displayed in their original currency.
                Different currencies are never added together.
            </div>

        </div>

        <div class="footer">
            MARITIME HRMS • Vessel Payroll Management
        </div>
    </div>


    <dialog id="modal" class="payrol-modal" style="width: min(760px, 96vw);">
        <div class="modalhead">
            <div>
                <h2 class="title"></h2>
                <small class="vessel-title">MV DEMO OCEAN · 2026-11 </small>
            </div>
            <button class="btn small" onclick="closeModal()">✕</button>
        </div>
        <div class="modalbody">
            <div class="row">
                <span class="tag good select-status">Confirmed</span>
                <span class="muted">Simulated role: Maker</span>
            </div>
            <div class="steps" style="margin: 14px 0;">
                <div class="step darft">Draft</div>
                <div class="step authorized"> Authorized </div>
                <div class="step approve">Approved</div>
                <div class="step dispatched">Dispatched</div>
                <div class="step confirmed">Confirmed</div>
            </div>
            <form id="payForm" method="post">
                @csrf
                @method('put');
                <div class="formgrid" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
                    <div>
                        <label>Payable days (contract-valid)
                            <input id="days" type="number" min="0" max="30" step="1" name="days"
                                value="30" required>
                        </label>
                    </div>

                    <div>
                        <label> Basic Salary USD
                            <input type="number" min="0" max="1000000" step="0.01" id="basic_salary"
                                name="basic_salary" value="150" disabled>
                        </label>
                    </div>

                    <div>
                        <label>Allowance USD
                            <input type="number" min="0" max="1000000" step="0.01" id="allowance"
                                name="allowance" value="150" required>
                        </label>
                    </div>

                    <div>
                        <label>Overtime USD
                            <input type="number" min="0" max="1000000" step="0.01" id="overtime"
                                name="overtime" value="200" required>
                        </label>
                    </div>

                    <div>
                        <label>Deductions USD
                            <input type="number" min="0" max="1000000" step="0.01" id="deduction"
                                name="deduction" value="0" required>
                        </label>
                    </div>

                    <div>
                        <label>Paid Amount USD (<small class="paid_amount_text"></small>)
                            <input type="number" min="0" max="1000000" step="0.01" id="paid_amount"
                                name="paid_amount" value="0">
                        </label>
                    </div>

                    <div>
                        <label>Payment Method / Payer
                            <select id="payer" name="payer">
                                <option value="Shipowner" selected>Shipowner</option>
                                <option value="Management Company">Management Company</option>
                            </select>
                        </label>
                    </div>

                    <div class="wide" style="grid-column: 1 / -1;">
                        <label>Internal Payroll Remarks
                            <textarea id="notes" name="notes" rows="2">

                            </textarea>
                        </label>
                    </div>
                </div>
                <p class="hint">
                    Contract basic: USD
                    <span class="text-contact-salary"></span> • Eligible days: <span class="text-payable-days"></span> /
                    30 • Current net:
                    USD <span class="current-ret"></span>
                </p>

                <div class="actions">
                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('payrolls.daft'))
                        <button class="btn danger form-btn darft" type="submit" name="status" value="draft">
                            Save Draft Changes
                        </button>
                    @endif

                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('payrolls.authorize'))
                        <button class="btn primary authorized form-btn" type="submit" name="status"
                            value="authorized"> Authrize </button>
                    @endif

                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('payrolls.approve'))
                        <button class="btn primary approved form-btn" type="submit" name="status" value="approved">
                            Approve </button>
                    @endif

                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('finance_dispatch'))
                        <button class="btn primary dispatched form-btn" type="submit" name="status"
                            value="dispatched"> Finance Dispatch </button>
                    @endif

                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('payrolls.confirme'))
                        <button class="btn primary confirmed form-btn" type="submit" name="status" value="confirmed">
                            Confirm </button>
                    @endif

                    <button class="btn" type="button" onclick="closeModal()">Close</button>
                </div>
            </form>

            <div style="margin-top:16px">
                <div class="tablewrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Evidence</th>
                                <th>Reference</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody class="reference-tr">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </dialog>

@endsection

@section('js')
    <script>
        $(document).on('click', '.payroll-edit', function() {

            let salary;

            try {
                salary = JSON.parse($(this).attr('data-salary'));
            } catch (error) {
                alert('Unable to load payroll information.');
                return;
            }

            $modal = $('#modal');
            $modal.find('.title').text(`Payroll Review — ${salary.crew.full_name}`)
            $modal.find('.vessel-title').text(
                `${salary.vessel?.name ?? 'Unknown Vessel'} · ${salary.month}/${salary.year}`)

            $modal.find('.select-status').text(
                salary.status.charAt(0).toUpperCase() + salary.status.slice(1)
            );

            let url = $(this).data('url');
            $modal.find('form').attr('action', url);

            $steps = $modal.find('.steps');
            $steps.find('.step').removeClass('.on').addClass('off');

            $('.form-btn').hide();

            if (salary.status === 'draft') {
                $steps.find('.darft').removeClass('off').addClass('on');
                $('.form-btn.darft').show();
                $('.form-btn.authorized').show();

            } else if (salary.status === 'authorized') {

                $steps.find('.darft, .authorized')
                    .removeClass('off').addClass('on');

                $('.form-btn.darft').show();
                $('.form-btn.approved').show();

            } else if (salary.status === 'approved') {

                $steps.find('.darft, .submited, .approve')
                    .removeClass('off').addClass('on');

                $('.form-btn.darft').show();
                $('.form-btn.dispatched').show();
                $('.form-btn.confirmed').show();

            } else if (salary.status === 'dispatched') {

                $steps.find('.step')
                    .removeClass('off').addClass('on');

                $steps.find('.confirmed')
                    .removeClass('on').addClass('off');

                $('.form-btn.darft').show();
                $('.form-btn.confirmed').show();

            } else if (salary.status === 'confirmed') {

                $steps.find('.step')
                    .removeClass('off').addClass('on');

            }

            let salaryDay = new Date(salary.day);
            let today = new Date();

            salaryDay.setHours(0, 0, 0, 0);
            today.setHours(0, 0, 0, 0);

            let payableDays = Math.max(
                0,
                Math.floor((today - salaryDay) / (1000 * 60 * 60 * 24)) + 1
            );

            $('#days').val(payableDays);

            $('#salary_id').val(salary.id);

            // Salary fields
            let fields = [
                'basic_salary',
                'allowance',
                'bonus',
                'overtime',
                'deduction',
                'gross_salary',
                'notes'
            ];

            fields.forEach(function(field) {
                $('#' + field).val(salary[field] ?? '');
            });


            let paid_amount = Number(salary.paid_amount || 0);

            let payable_amount = (Number(salary.net_salary || 0) / 30) * payableDays;

            let due_amount = payable_amount - paid_amount;

            $('.paid_amount_text').text(paid_amount.toFixed(2));

            $('.text-contact-salary').text(
                Number(salary.net_salary || 0).toFixed(2)
            );

            $('.text-payable-days').text(payableDays);

            $('.current-ret').text(
                due_amount.toFixed(2)
            );
            $('.paid_amount_text').text(paid_amount.toFixed(2));
            $('.text-contact-salary').text(Number(salary.net_salary || 0).toFixed(2));
            $('.text-payable-days').text(payableDays);
            $('.current-ret').text(due_amount.toFixed(2))

            $('#paid_amount')
                .val(due_amount.toFixed(2))
                .attr('min', 0.0)
                .attr('max', due_amount.toFixed(2));

            $('.reference-tr').html(`
                <tr>
                    <td>Draft By</td>
                    <td>${salary.draft_user?.name ?? 'N/A'}</td>
                    <td>${formatDate(salary.draft_at)}</td>
                </tr>

                <tr>
                    <td>Approved By</td>
                    <td>${salary.approve_user?.name ?? 'N/A'}</td>
                    <td>${formatDate(salary.approved_at)}</td>
                </tr>

                <tr>
                    <td>Authorized By</td>
                    <td>${salary.authorize_user?.name ?? 'N/A'}</td>
                    <td>${formatDate(salary.authorized_at)}</td>
                </tr>

                <tr>
                    <td>Dispatched By</td>
                    <td>${salary.dispatch_user?.name ?? 'N/A'}</td>
                    <td>${formatDate(salary.dispatched_at)}</td>
                </tr>

                <tr>
                    <td>Confirmed By</td>
                    <td>${salary.confirm_user?.name ?? 'N/A'}</td>
                    <td>${formatDate(salary.confirmed_at)}</td>
                </tr>
            `);
        });

        function formatDate(date) {
            if (!date) return 'N/A';

            const d = new Date(date);

            if (isNaN(d.getTime())) return 'N/A';

            return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
        }
    </script>
@endsection
