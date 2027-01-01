```blade
@extends('layouts.admin')

@section('content')
    <div id="page">

        <div class="head">
            <div>
                <div class="eyebrow">05 / Salary control</div>
                <h1>Dispatch &amp; Approvals</h1>
            </div>

            <div class="actions">
                <a class="btn primary" href="{{ route('admin.payrolls.fleet.summary') }}">Fleet Summary</a>
            </div>
        </div>

        <div class="notice warn">
            <b>Safety:</b> Approval, separation of duties and bank proof verification
            require backend enforcement.
        </div>

        {{-- FILTERS --}}
        <form action="{{ route('admin.payrolls.lists') }}" method="GET">
            <div class="filterbar">

                <label>
                    Payroll Month
                    <select name="month">
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" @selected($selectedMonth == $i)>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                </label>

                <label>
                    Year
                    <select name="year">
                        @foreach (range(now()->year - 3, now()->year + 1) as $year)
                            <option value="{{ $year }}" @selected($selectedYear == $year)>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Crew
                    <select name="crew_id">
                        <option value="">All Crews</option>
                        @foreach ($crews as $crew)
                            <option value="{{ $crew->id }}" @selected($selectedCrewId == $crew->id)>
                                {{ $crew->full_name }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Vessel
                    <select name="vessel_id">
                        <option value="">All Vessels</option>
                        @foreach ($vessels as $salary)
                            <option value="{{ $salary->vessel_id }}" @selected($selectedVessel == $salary->vessel_id)>
                                {{ $salary->vessel->name ?? 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Workflow Status
                    <select name="status">
                        <option value="">All Status</option>
                        @foreach (['draft', 'authorized', 'approved', 'dispatched', 'confirmed'] as $item)
                            <option value="{{ $item }}" @selected($status == $item)>
                                {{ ucfirst($item) }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <button type="submit" class="btn primary">Filter</button>

                <a href="{{ route('admin.payrolls.lists') }}" class="btn">
                    Reset
                </a>

            </div>
        </form>

        <div class="card">

            {{-- WORKFLOW COUNTS --}}
            <div class="steps">

                @php
                    $workflowStatuses = ['Draft', 'Submitted', 'Approved', 'Dispatched', 'Confirmed'];
                @endphp

                @foreach ($workflowStatuses as $workflowStatus)
                    <div class="step {{ $status == $workflowStatus ? 'active' : '' }}">
                        {{ $workflowStatus }}

                        <small style="display:block">
                            {{ \App\Models\Salary::where('month', $selectedMonth)->where('year', $selectedYear)->where('status', $workflowStatus)->count() }}
                            records
                        </small>
                    </div>
                @endforeach

            </div>

            {{-- SALARY TABLE --}}
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Crew / Vessel</th>
                            <th>Period</th>
                            <th>Net USD</th>
                            <th>Current Status</th>
                            <th>Approval / Dispatch Proof</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($salaries as $salary)
                            <tr>
                                <td>
                                    <b>{{ $salary->crew->full_name ?? 'N/A' }}</b>
                                    <small>
                                        {{ $salary->vessel->name ?? 'N/A' }}
                                    </small>
                                </td>

                                <td>
                                    {{ sprintf('%04d-%02d', $salary->year, $salary->month) }}
                                </td>

                                <td>
                                    USD {{ number_format($salary->net_salary ?? 0, 2) }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match ($salary->status) {
                                            'confirmed' => 'good',
                                            'Approved' => 'good',
                                            'dispatched' => 'blue',
                                            'authorized' => 'warn',
                                            'draft' => 'warn',
                                            default => '',
                                        };
                                    @endphp

                                    <span class="tag {{ $statusClass }}">
                                        {{ ucfirst($salary->status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $salary->approve_user->name ?? 'Approval pending' }}
                                    <small>
                                        {{ $salary->dispatch_user->name ?? 'No dispatch proof' }}
                                    </small>
                                </td>

                                <td>
                                    @if (auth()->user()->hasRole('super-admin') || auth()->user()->hasPermission('payrolls.create'))
                                        <button type="button" data-salary='@json($salary)'
                                            data-url="{{ route('admin.payrolls.update', $salary->id) }}"
                                            class="btn primary modal-btn payroll-edit" data-target=".payrol-modal">
                                            Review / Next →
                                        </button>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" style="text-align:center;padding:30px;">
                                    No salary records found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div style="padding:15px;">
                {{ $salaries->links() }}
            </div>

        </div>

        <div class="footer">
            MARITIME HRMS • Payroll Management System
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
                        <label> Basic Salary
                            <input type="number" min="0" max="1000000" step="0.01" id="basic_salary"
                                name="basic_salary" value="150" readonly>
                        </label>
                    </div>

                    <div>
                        <label>leave pay
                            <input type="number" min="0" max="1000000" step="0.01" id="leave_pay"
                                name="leave_pay" value="200" required readonly>
                        </label>
                    </div>

                    <div>
                        <label>Allowance
                            <input type="number" min="0" max="1000000" step="0.01" id="allowance"
                                name="allowance" value="150" required readonly>
                        </label>
                    </div>

                    <div>
                        <label>Overtime
                            <input type="number" min="0" max="1000000" step="0.01" id="overtime"
                                name="overtime" value="200" required readonly>
                        </label>
                    </div>

                    <div>
                        <label for="bonus">Bonus</label>
                        <input type="number" min="0" max="1000000" step="0.01" id="bonus"
                            name="bonus" value="200" required>
                    </div>

                    <div>
                        <label for="crew_incentive">Crew Incentive</label>
                        <input type="number" min="0" max="1000000" step="0.01" id="crew_incentive"
                            name="crew_incentive" value="200" required>
                    </div>

                    <div>
                        <label>Gross Salary
                            <input type="number" id="gross_salary" name="gross_salary" value="0" readonly>
                        </label>
                    </div>

                    <div>
                        <label> Advance Deductions
                            <input type="number" min="0" max="1000000" step="0.01" id="advance_deduction"
                                name="advance_deduction" value="0" required>
                        </label>
                    </div>

                    <div>
                        <label> Agency Deductions
                            <input type="number" min="0" max="1000000" step="0.01" id="agency_deduction"
                                name="agency_deduction" value="0" required>
                        </label>
                    </div>

                    <div>
                        <label>Net Salary
                            <input type="number" id="net_salary" name="net_salary" value="0" readonly>
                        </label>
                    </div>

                    <div>
                        <label>Paid Amount (<small class="paid_amount_text"></small>)
                            <input type="number" min="0" max="1000000" step="0.01" id="paid_amount"
                                name="paid_amount" placeholder="Enter payment amount">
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
                    Contract basic:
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
                'leave_pay',
                'bonus',
                'overtime',
                'crew_incentive',
                'advance_deduction',
                'agency_deduction',
                'gross_salary',
                'net_salary',
                'notes'
            ];

            fields.forEach(function(field) {
                $('#' + field).val(salary[field] ?? '');
            });

            $('#paid_amount').data('paid', Number(salary.paid_amount || 0));
            $('.paid_amount_text').text(salary.paid_amount);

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

            calculatePayroll();
        });

        function formatDate(date) {
            if (!date) return 'N/A';

            const d = new Date(date);

            if (isNaN(d.getTime())) return 'N/A';

            return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
        }

        function calculatePayroll() {

            const payableDays = Number($('#days').val()) || 0;

            const basic = Number($('#basic_salary').val()) || 0;
            const allowance = Number($('#allowance').val()) || 0;
            const leavePay = Number($('#leave_pay').val()) || 0;
            const overtime = Number($('#overtime').val()) || 0;
            const bonus = Number($('#bonus').val()) || 0;
            const incentive = Number($('#crew_incentive').val()) || 0;

            const deduction = Number($('#agency_deduction').val()) || 0;
            const advance = Number($('#advance_deduction').val()) || 0;

            const payableBasic = (basic / 30) * payableDays;

            const gross = payableBasic + allowance + leavePay +
                overtime + bonus + incentive;

            const net = gross - deduction - advance;

            const paidAmount = Number($('#paid_amount').data('paid') || 0);

            const dueAmount = Math.max(0, net - paidAmount);

            $('#gross_salary').val(gross.toFixed(2));
            $('#net_salary').val(net.toFixed(2));

            $('.current-ret').text(dueAmount.toFixed(2));
            $('.paid_amount_text').text(paidAmount.toFixed(2));
            $('.text-payable-days').text(payableDays);

            $('#paid_amount')
                .val('')
                .attr('min', 0)
                .attr('max', dueAmount.toFixed(2))
                .attr('placeholder', `Enter payable amount (Due: ${dueAmount.toFixed(2)})`);
        }

        $(document).on('input',
            '#allowance, #leave_pay, #overtime, #bonus, #crew_incentive, #agency_deduction, #advance_deduction, #days',
            calculatePayroll
        );
    </script>
@endsection
