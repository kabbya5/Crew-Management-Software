@extends('layouts.admin')

@section('content')
    <div id="page">
        {{-- Header --}}
        <div class="head">
            <div>
                <div class="eyebrow">03 / Individual salary</div>
                <h1>Individual Crew Payroll</h1>
                <div class="lead">
                    View each crew member's individual salary, payslips, and payment history.
                </div>
            </div>

            <div class="actions">
                @if ($salary)
                    <a target="_blank" href="{{route('admin.payrolls.show', [$salary->id, 'print' => 'print'])}}" class="btn primary">
                        Print Individual Payslip
                     </a>
                @endif
            </div>
        </div>

        {{-- Filters --}}
        <form action="{{ url()->current() }}" method="GET">
            <div class="filterbar">

                <label>
                    Select Crew
                    <select name="crew_id" id="crewSelect" onchange="this.form.submit()">
                        @foreach ($crews as $crew)
                            <option value="{{ $crew->id }}" @selected($selectedCrewId == $crew->id)>
                                {{ $crew->full_name }}
                                • {{ $crew->rank->name }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Vissel
                    <select name="vessel_id" id="vesselSelect" onchange="this.form.submit()">
                        <option value=""> Select Vessel </option>
                        @foreach ($vessels as $vessel)
                            <option value="{{ $vessel->vessel_id }}" @selected($selectedVessel == $vessel->vessel_id)>
                                {{ $vessel->vessel->name }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Salary Month
                    <select name="month" onchange="this.form.submit()">
                        @foreach (range(1, 12) as $month)
                            <option value="{{ $month }}" @selected($selectedMonth == $month)>
                                {{ date('F', mktime(0, 0, 0, $month, 1)) }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Salary Year
                    <input type="number" name="year" value="{{ $selectedYear }}" onchange="this.form.submit()">
                </label>

                @if ($selectedVessel)
                    <input type="hidden" name="vessel_id" value="{{ $selectedVessel }}">
                @endif

            </div>
        </form>

        @if ($selectedCrew)

            <div class="split">

                {{-- LEFT: Individual Salary --}}
                <div class="card">

                    <div class="row">
                        <h2>{{ $selectedCrew->full_name }}</h2>

                        @if ($salary)
                            <span
                                class="tag {{ in_array($salary->status, ['approved', 'confirmed', 'authorized']) ? 'good' : 'warn' }}">
                                {{ ucfirst($salary->status) }}
                            </span>
                        @else
                            <span class="tag">No Payroll</span>
                        @endif
                    </div>

                    <p class="muted">
                        {{ $selectedCrew->crew_id ?? 'N/A' }}
                        • {{ $selectedCrew->rank->name ?? 'N/A' }}
                        • {{ $selectedCrew->nationality ?? 'N/A' }}

                        <br>

                        {{ $salary?->vessel?->name ?? 'No Vessel Assigned' }}
                        • {{ sprintf('%04d-%02d', $selectedYear, $selectedMonth) }}
                    </p>

                    @if ($salary)
                        @php
                            $currency = $salary->currency ?? 'USD';

                            $contractSalary = $salary->net_salary ?? 0;
                            $basicSalary = $salary->basic_salary ?? 0;
                            $allowance = $salary->allowance ?? 0;
                            $overtime = $salary->overtime ?? 0;
                            $deduction = $salary->deduction ?? 0;
                            $advanceDeduction = $salary->advance_deduction ?? 0;

                            $netSalary = $salary->net_salary ?? 0;
                            $paidAmount = $salary->paid_amount ?? 0;
                            $dueAmount = max(0, $netSalary - $paidAmount);
                        @endphp

                        {{-- KPI --}}
                        <div class="grid three">

                            <div class="card kpi">
                                <span class="k-title">Contract Salary</span>
                                <b>{{ $currency }} {{ number_format($contractSalary, 2) }}</b>
                                <span class="foot">Monthly contract salary</span>
                            </div>

                            <div class="card kpi">
                                <span class="k-title">Paid Amount</span>
                                <b>{{ $currency }} {{ number_format($paidAmount, 2) }}</b>
                                <span class="foot">Total confirmed payment</span>
                            </div>

                            <div class="card kpi">
                                <span class="k-title">Outstanding</span>
                                <b>{{ $currency }} {{ number_format($dueAmount, 2) }}</b>
                                <span class="foot">Remaining payable amount</span>
                            </div>

                        </div>

                        {{-- Salary Calculation --}}
                        <h3>Salary Calculation</h3>

                        <div class="statline">
                            <span>Basic Salary</span>
                            <b>{{ $currency }} {{ number_format($basicSalary, 2) }}</b>
                        </div>

                        <div class="statline">
                            <span>Allowances</span>
                            <b>+ {{ $currency }} {{ number_format($allowance, 2) }}</b>
                        </div>

                        <div class="statline">
                            <span>Overtime</span>
                            <b>+ {{ $currency }} {{ number_format($overtime, 2) }}</b>
                        </div>

                        <div class="statline">
                            <span>Deductions</span>
                            <b>− {{ $currency }} {{ number_format($deduction, 2) }}</b>
                        </div>

                        <div class="statline">
                            <span>Advance Adjustment</span>
                            <b>− {{ $currency }} {{ number_format($advanceDeduction, 2) }}</b>
                        </div>

                        {{-- Net Salary --}}
                        <div class="total">
                            <div class="muted">NET PAYABLE</div>

                            <div class="n">
                                {{ $currency }} {{ number_format($netSalary, 2) }}
                            </div>

                            <div>
                                Paid: {{ $currency }} {{ number_format($paidAmount, 2) }}
                                · Outstanding: {{ $currency }} {{ number_format($dueAmount, 2) }}
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="actions" style="margin-top:15px">
                            @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('payrolls.create'))
                                <button type="button" data-salary='@json($salary)'
                                    data-url="{{ route('admin.payrolls.update', $salary->id) }}"
                                    class="btn primary modal-btn payroll-edit" data-target=".payrol-modal">
                                    Review / Update Payroll
                                </button>
                            @endif

                            <a target="_blank" href="{{route('admin.payrolls.show', [$salary->id, 'print' => 'print'])}}" class="btn" onclick="printPayslip()">
                                Print Payslip
                            </a>

                        </div>
                    @else
                        <div class="notice" style="margin-top:18px">
                            No salary record found for
                            <strong>{{ $selectedCrew->full_name }}</strong>
                            for {{ sprintf('%04d-%02d', $selectedYear, $selectedMonth) }}.

                            Please select another payroll month or year.
                        </div>
                    @endif

                </div>

                {{-- RIGHT: Payment History --}}
                <div class="card">

                    <h2>Individual Payment History</h2>

                    <div class="tablewrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Period / Vessel</th>
                                    <th>Net</th>
                                    <th>Status</th>
                                    <th>View</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($paymentHistory as $history)
                                    <tr>
                                        <td>
                                            {{ sprintf('%04d-%02d', $history->year, $history->month) }}

                                            <small>
                                                {{ $history->vessel?->name ?? 'N/A' }}
                                            </small>
                                        </td>

                                        <td>
                                            {{ $history->currency ?? 'USD' }}
                                            {{ number_format($history->net_salary ?? 0, 2) }}
                                        </td>

                                        <td>
                                            <span
                                                class="tag {{ in_array($history->status, ['approved', 'dispatched', 'confirmed', 'paid']) ? 'good' : '' }}">
                                                {{ ucfirst($history->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            <a class="btn small" target="_blank"
                                                href="{{ route('admin.payrolls.show', $history->id)}}">
                                                View
                                            </a>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4">
                                            No payment history found.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    <div class="notice" style="margin-top:18px">
                        One Crew ID → Multiple Contracts and Monthly Payslips.

                        Payroll belongs to a specific contract, so historical
                        salary records remain preserved.
                    </div>

                    {{-- Approval Evidence --}}
                    @if ($salary)
                        <h3>Payroll Approval History</h3>

                        <div class="statline">
                            <span>Payroll ID</span>
                            <b>PY-{{ str_pad($salary->id, 4, '0', STR_PAD_LEFT) }}</b>
                        </div>

                        <div class="statline">
                            <span>Draft By</span>
                            <b>{{ $salary->draft_user?->name ?? 'N/A' }}</b>
                        </div>

                        <div class="statline">
                            <span>Draft Date</span>
                            <b>{{ $salary->draft_at ? \Carbon\Carbon::parse($salary->draft_at)->format('Y-m-d') : 'N/A' }}</b>
                        </div>

                        <div class="statline">
                            <span>Approved By</span>
                            <b>{{ $salary->approve_user?->name ?? 'N/A' }}</b>
                        </div>

                        <div class="statline">
                            <span>Approved Date</span>
                            <b>{{ $salary->approved_at ? \Carbon\Carbon::parse($salary->approved_at)->format('Y-m-d') : 'N/A' }}</b>
                        </div>

                        <div class="statline">
                            <span>Authorized By</span>
                            <b>{{ $salary->authorize_user?->name ?? 'N/A' }}</b>
                        </div>

                        <div class="statline">
                            <span>Authorized Date</span>
                            <b>{{ $salary->authorized_at ? \Carbon\Carbon::parse($salary->authorized_at)->format('Y-m-d') : 'N/A' }}</b>
                        </div>

                        <div class="statline">
                            <span>Dispatched By</span>
                            <b>{{ $salary->dispatch_user?->name ?? 'N/A' }}</b>
                        </div>

                        <div class="statline">
                            <span>Dispatched Date</span>
                            <b>{{ $salary->dispatched_at ? \Carbon\Carbon::parse($salary->dispatched_at)->format('Y-m-d') : 'N/A' }}</b>
                        </div>

                        <div class="statline">
                            <span>Confirmed By</span>
                            <b>{{ $salary->confirm_user?->name ?? 'N/A' }}</b>
                        </div>

                        <div class="statline">
                            <span>Confirmed Date</span>
                            <b>{{ $salary->confirmed_at ? \Carbon\Carbon::parse($salary->confirmed_at)->format('Y-m-d') : 'N/A' }}</b>
                        </div>
                    @endif

                </div>

            </div>
        @else
            <div class="card">
                <div class="notice">
                    No onboarded crew members found.
                </div>
            </div>

        @endif

        <div class="footer">
            MARITIME HRMS • Individual Crew Payroll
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
                            <input id="days" type="number" min="0" max="30" step="1"
                                name="days" value="30" required>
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
