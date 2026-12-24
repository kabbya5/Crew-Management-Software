
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('asset/css/admin.css') }}">

    <title>Salary Payslip - {{ $salary->crew?->full_name }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #f1f3f6;
            margin: 0;
            padding: 0;
            color: #172033;
            font-family: Arial, sans-serif;
            font-size: 13px;
        }

        /* Print Actions */
        .print-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 20px;
        }

        .print-actions button {
            padding: 10px 20px;
            border: 0;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .print-btn {
            background: #172033;
            color: white;
        }

        .close-btn {
            background: #e1e5eb;
            color: #172033;
        }

        /* Main Container */
        .print-container {
            max-width: 850px;
            margin: 20px auto;
            background: #fff;
            padding: 35px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .08);
        }

        /* Company Header */
        .brand {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            border-bottom: 3px solid #172033;
            padding-bottom: 20px;
            margin-bottom: 25px;
            min-height: 120px;
        }

        .brand-company {
            text-align: center;
            width: 100%;
            padding: 0 100px;
        }

        .brand-company .company-logo {
            max-width: 110px;
            max-height: 60px;
            object-fit: contain;
            margin-bottom: 7px;
        }

        .brand-company h1 {
            margin: 0;
            font-size: 25px;
            letter-spacing: 1px;
            color: #172033;
        }

        .brand-company p {
            margin: 5px 0 0;
            color: #667085;
            font-size: 11px;
            line-height: 1.5;
        }

        /* Crew Photo */
        .brand .photo {
            position: absolute;
            right: 0;
            top: 0;
            width: 75px;
            height: 85px;
            overflow: hidden;
            border: 1px solid #e1e5eb;
            border-radius: 5px;
        }

        .brand .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Document Title */
        .document-title {
            text-align: center;
            margin: 25px 0;
        }

        .document-title h2 {
            font-size: 22px;
            margin: 0 0 7px;
            text-transform: uppercase;
        }

        .document-title p {
            color: #667085;
            margin: 0;
        }

        /* Sections */
        .section {
            margin-top: 25px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .section h3 {
            background: #172033;
            color: white;
            padding: 10px 13px;
            margin: 0 0 12px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        /* Information Grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 25px;
            padding: 5px 3px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .info-item label {
            color: #667085;
            font-size: 11px;
        }

        .info-item strong {
            font-size: 13px;
            font-weight: 600;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        .salary-table th,
        .salary-table td,
        .approval-table th,
        .approval-table td {
            border: 1px solid #e1e5eb;
            padding: 10px;
            text-align: left;
        }

        .salary-table th,
        .approval-table th {
            background: #f1f3f6;
            font-size: 11px;
            text-transform: uppercase;
        }

        .salary-table td:last-child,
        .salary-table th:last-child {
            text-align: right;
        }

        .salary-table .deduction td:last-child {
            color: #b42318;
        }

        .salary-table .subtotal td {
            background: #f8fafc;
            font-weight: bold;
        }

        .salary-table .net-row td {
            background: #172033;
            color: white;
            font-size: 15px;
            font-weight: bold;
        }

        /* Payment Summary */
        .payment-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 18px;
        }

        .summary-box {
            border: 1px solid #e1e5eb;
            padding: 14px;
            border-radius: 5px;
        }

        .summary-box span {
            display: block;
            font-size: 11px;
            color: #667085;
            margin-bottom: 8px;
        }

        .summary-box strong {
            font-size: 16px;
        }

        .summary-box.due strong {
            color: #b42318;
        }

        .summary-box.paid strong {
            color: #027a48;
        }

        /* Status */
        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            background: #e8f7ee;
            color: #027a48;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }

        .status.pending {
            background: #fff4e5;
            color: #b54708;
        }

        .status.rejected {
            background: #feeceb;
            color: #b42318;
        }

        /* Notes */
        .notes {
            border: 1px solid #e1e5eb;
            background: #f8fafc;
            padding: 13px;
            line-height: 1.6;
            border-radius: 4px;
        }

        /* Signatures */
        .signatures {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 65px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .signature {
            border-top: 1px solid #667085;
            text-align: center;
            padding-top: 9px;
            font-size: 11px;
            color: #667085;
        }

        /* Footer */
        .footer {
            border-top: 1px solid #e1e5eb;
            margin-top: 35px;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            color: #667085;
            font-size: 10px;
        }

        /* Print */
        @media print {

            @page {
                size: A4 portrait;
                margin: 12mm 10mm 20mm 10mm;

                @bottom-right {
                    content: "Page " counter(page) " of " counter(pages);
                    font-family: Arial, sans-serif;
                    font-size: 10px;
                    color: #667085;
                }
            }

            html,
            body {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .print-actions {
                display: none !important;
            }

            .print-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
            }

            .section,
            .brand,
            .document-title,
            .payment-summary,
            .signatures {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body>

    @php
        $crew = $salary->crew;
        $vessel = $salary->vessel;

        $currency = $salary->currency ?? 'USD';

        $contractSalary = (float) $salary->contract_salary;
        $basicSalary = (float) $salary->basic_salary;
        $allowance = (float) $salary->allowance;
        $bonus = (float) $salary->bonus;
        $overtime = (float) $salary->overtime;

        $grossSalary = (float) $salary->gross_salary;

        $deduction = (float) $salary->deduction;
        $advanceDeduction = (float) $salary->advance_deduction;

        $netSalary = (float) $salary->net_salary;
        $paidAmount = (float) $salary->paid_amount;

        $dueAmount = max(0, $netSalary - $paidAmount);

        $formatMoney = function ($amount) use ($currency) {
            return $currency . ' ' . number_format((float) $amount, 2);
        };

        $formatDate = function ($date) {
            return $date
                ? \Carbon\Carbon::parse($date)->format('d M Y')
                : 'N/A';
        };

        $approvalHistory = [
            [
                'title' => 'Draft',
                'user' => $salary->draft_user?->name,
                'date' => $salary->draft_at,
            ],
            [
                'title' => 'Approved',
                'user' => $salary->approve_user?->name,
                'date' => $salary->approved_at,
            ],
            [
                'title' => 'Authorized',
                'user' => $salary->authorize_user?->name,
                'date' => $salary->authorized_at,
            ],
            [
                'title' => 'Dispatched',
                'user' => $salary->dispatch_user?->name,
                'date' => $salary->dispatched_at,
            ],
            [
                'title' => 'Confirmed',
                'user' => $salary->confirm_user?->name,
                'date' => $salary->confirmed_at,
            ],
        ];
    @endphp

    {{-- Print Actions --}}
    <div class="print-actions">
        <button type="button" class="print-btn" onclick="window.print()">
            Print Payslip
        </button>

        <button type="button" class="close-btn" onclick="window.close()">
            Close
        </button>
    </div>

    <div class="print-container">

        {{-- COMPANY HEADER --}}
        <div class="brand">

            <div class="brand-company">

                {{-- Company Logo --}}
                @if($company?->logo && file_exists(public_path($company->logo)))
                    <div>
                        <img
                            src="{{ asset($company->logo) }}"
                            alt="{{ $company->name }} Logo"
                            class="company-logo"
                        >
                    </div>
                @endif

                {{-- Company Name --}}
                <h1>
                    {{ $company?->name ?? 'MARITIME HRMS' }}
                </h1>

                {{-- Company Address --}}
                @if($company?->address)
                    <p>
                        {{ $company->address }}
                    </p>
                @endif

                {{-- Company Phone and Email --}}
                @if($company?->phone || $company?->email)
                    <p>
                        @if($company?->phone)
                            Phone: {{ $company->phone }}
                        @endif

                        @if($company?->phone && $company?->email)
                            &nbsp; | &nbsp;
                        @endif

                        @if($company?->email)
                            Email: {{ $company->email }}
                        @endif
                    </p>
                @endif

                <p>Individual Crew Salary Statement</p>

            </div>
        </div>

        {{-- DOCUMENT TITLE --}}
        <div class="document-title">

            <h2>Salary Payslip</h2>

            <p>
                Payroll Period:
                <strong>
                    {{ date('F', mktime(0, 0, 0, $salary->month, 1)) }}
                    {{ $salary->year }}
                </strong>
            </p>

            <p style="margin-top: 10px;">
                <span class="status {{ in_array($salary->status, ['rejected', 'cancelled']) ? 'rejected' : (in_array($salary->status, ['draft', 'pending']) ? 'pending' : '') }}">
                    {{ ucfirst(str_replace('_', ' ', $salary->status)) }}
                </span>
            </p>

        </div>

        {{-- 01 CREW INFORMATION --}}
        <section class="section">

            <h3>01 · Crew Information</h3>

            <div class="info-grid">

                <div class="info-item">
                    <label>Crew Name</label>
                    <strong>{{ $crew?->full_name ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <label>Crew ID</label>
                    <strong>
                        {{ $crew?->crew_code ?? ($crew?->crew_id ?? 'N/A') }}
                    </strong>
                </div>

                <div class="info-item">
                    <label>Rank / Position</label>
                    <strong>{{ $crew?->rank_applied_for ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <label>Nationality</label>
                    <strong>{{ $crew?->nationality ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <label>Mobile</label>
                    <strong>{{ $crew?->mobile ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <label>Payroll Reference</label>
                    <strong>
                        PY-{{ str_pad($salary->id, 4, '0', STR_PAD_LEFT) }}
                    </strong>
                </div>

            </div>

        </section>

        {{-- 02 VESSEL & CONTRACT --}}
        <section class="section">

            <h3>02 · Vessel & Contract Information</h3>

            <div class="info-grid">

                <div class="info-item">
                    <label>Vessel Name</label>
                    <strong>{{ $vessel?->name ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <label>Contract Months</label>
                    <strong>{{ $salary->contract_months }} Months</strong>
                </div>

                <div class="info-item">
                    <label>Contract Salary</label>
                    <strong>{{ $formatMoney($contractSalary) }}</strong>
                </div>

                <div class="info-item">
                    <label>Payer</label>
                    <strong>{{ $salary->payer ?? 'N/A' }}</strong>
                </div>

                <div class="info-item">
                    <label>Payroll Date</label>
                    <strong>{{ $formatDate($salary->day) }}</strong>
                </div>

                <div class="info-item">
                    <label>Application Reference</label>
                    <strong>{{ $salary->application_id ?? 'N/A' }}</strong>
                </div>

            </div>

        </section>

        {{-- 03 SALARY BREAKDOWN --}}
        <section class="section">

            <h3>03 · Salary Breakdown</h3>

            <table class="salary-table">

                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Amount ({{ $currency }})</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>Contract Salary</td>
                        <td>{{ number_format($contractSalary, 2) }}</td>
                    </tr>

                    <tr>
                        <td>Basic Salary</td>
                        <td>{{ number_format($basicSalary, 2) }}</td>
                    </tr>

                    <tr>
                        <td>Allowances</td>
                        <td>{{ number_format($allowance, 2) }}</td>
                    </tr>

                    <tr>
                        <td>Bonus</td>
                        <td>{{ number_format($bonus, 2) }}</td>
                    </tr>

                    <tr>
                        <td>Overtime</td>
                        <td>{{ number_format($overtime, 2) }}</td>
                    </tr>

                    <tr class="subtotal">
                        <td>Gross Salary</td>
                        <td>{{ number_format($grossSalary, 2) }}</td>
                    </tr>

                    <tr class="deduction">
                        <td>Deduction</td>
                        <td>- {{ number_format($deduction, 2) }}</td>
                    </tr>

                    <tr class="deduction">
                        <td>Advance Deduction</td>
                        <td>- {{ number_format($advanceDeduction, 2) }}</td>
                    </tr>

                    <tr class="net-row">
                        <td>NET PAYABLE</td>
                        <td>{{ number_format($netSalary, 2) }}</td>
                    </tr>

                </tbody>

            </table>

        </section>

        {{-- 04 PAYMENT SUMMARY --}}
        <section class="section">

            <h3>04 · Payment Summary</h3>

            <div class="payment-summary">

                <div class="summary-box">
                    <span>Net Salary</span>
                    <strong>{{ $formatMoney($netSalary) }}</strong>
                </div>

                <div class="summary-box paid">
                    <span>Paid Amount</span>
                    <strong>{{ $formatMoney($paidAmount) }}</strong>
                </div>

                <div class="summary-box due">
                    <span>Outstanding</span>
                    <strong>{{ $formatMoney($dueAmount) }}</strong>
                </div>

            </div>

        </section>

        {{-- 05 APPROVAL HISTORY --}}
        <section class="section">

            <h3>05 · Payroll Approval History</h3>

            <table class="approval-table">

                <thead>
                    <tr>
                        <th>Process</th>
                        <th>Responsible Person</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($approvalHistory as $approval)
                        <tr>
                            <td>
                                <strong>{{ $approval['title'] }}</strong>
                            </td>

                            <td>{{ $approval['user'] ?? 'N/A' }}</td>

                            <td>{{ $formatDate($approval['date']) }}</td>
                        </tr>
                    @endforeach

                </tbody>

            </table>

        </section>

        {{-- 06 NOTES --}}
        @if ($salary->notes)

            <section class="section">

                <h3>06 · Payroll Notes</h3>

                <div class="notes">
                    {{ $salary->notes }}
                </div>

            </section>

        @endif

        {{-- SIGNATURES --}}
        <div class="signatures">

            <div class="signature">
                Prepared By
            </div>

            <div class="signature">
                Authorized By
            </div>

            <div class="signature">
                Received / Confirmed By
            </div>

        </div>

        {{-- FOOTER --}}
        <div class="footer">

            <span>
                {{ $company?->name ?? 'MARITIME HRMS' }} · Individual Crew Payslip
            </span>

            <span>
                Generated: {{ now()->format('d M Y, h:i A') }}
            </span>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const print = @json($print ?? null);

            if (print === 'print') {
                setTimeout(function () {
                    window.print();
                }, 500);
            }

        });
    </script>

</body>

</html>
