
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Crew Payroll Report</title>

    <style>
        @page {
            margin: 25px 18px 40px 18px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 7px;
            color: #222;
        }

        /* Company Header */
        .company-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .company-logo {
            max-height: 55px;
            max-width: 120px;
            margin-bottom: 5px;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 6px;
            color: #1f2937;
        }

        .company-details {
            font-size: 9px;
            line-height: 1.7;
            color: #555;
            margin: 0;
        }

        /* Report Header */
        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h2 {
            font-size: 15px;
            margin: 0;
            padding: 8px;
            color: #fff;
            background: #1f2937;
        }

        .info-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 4px;
            border: none;
            font-size: 9px;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .payroll-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .payroll-table th,
        .payroll-table td {
            border: 1px solid #aaa;
            padding: 5px 2px;
            text-align: center;
            word-wrap: break-word;
        }

        .payroll-table th {
            background: #1f2937;
            color: #fff;
            font-weight: bold;
            font-size: 6.5px;
        }

        .payroll-table td {
            font-size: 6.5px;
        }

        .payroll-table tbody tr {
            page-break-inside: avoid;
        }

        .total-row {
            background: #1f2937;
            color: #fff;
            font-weight: bold;
        }

        .total-row td {
            font-weight: bold;
        }

        .footer {
            position: fixed;
            bottom: -25px;
            left: 0;
            right: 0;
            text-align: right;
            font-size: 8px;
        }
    </style>
</head>

<body>

    {{-- Company Details --}}
    @if($company)
        <div class="company-header">

            {{-- Company Logo --}}
            @if($company->logo && file_exists(public_path($company->logo)))
                <div>
                    <img
                        src="{{ public_path($company->logo) }}"
                        class="company-logo"
                    >
                </div>
            @endif

            {{-- Company Name --}}
            <h1 class="company-name">
                {{ $company->name }}
            </h1>

            {{-- Company Address --}}
            @if($company->address)
                <p class="company-details">
                    Address: {{ $company->address }}
                </p>
            @endif

            {{-- Company Phone --}}
            @if($company->phone)
                <p class="company-details">
                    Phone: {{ $company->phone }}
                </p>
            @endif

            {{-- Company Email --}}
            @if($company->email)
                <p class="company-details">
                    Email: {{ $company->email }}
                </p>
            @endif

        </div>
    @endif

    {{-- Report Header --}}
    <div class="header">
        <h2>CREW PAYROLL REPORT</h2>
    </div>

    {{-- Payroll Information --}}
    <table class="info-table">
        <tr>
            <td width="35%">
                <strong>Payroll Month:</strong>
                {{ $monthName }} {{ $validated['year'] }}
            </td>

            <td width="30%">
                <strong>Generated Date:</strong>
                {{ now()->format('d M Y') }}
            </td>

            @if($vesselName !== 'All Vessels')
                <td width="35%">
                    <strong>Vessel:</strong>
                    {{ $vesselName }}
                </td>
            @endif
        </tr>
    </table>

    {{-- Payroll Details --}}
    <div class="section-title">
        PAYROLL DETAILS
    </div>

    <table class="payroll-table">

        <thead>
            <tr>
                <th>SL</th>
                <th>Crew Code</th>
                <th>Crew Name</th>
                <th>Vessel</th>
                <th>Basic</th>
                <th>Allowance</th>
                <th>Bonus</th>
                <th>Overtime</th>
                <th>Gross</th>
                <th>Deduction</th>
                <th>Net Salary</th>
                <th>Paid</th>
                <th>Due</th>
                <th>Currency</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            {{-- Individual Crew Salary --}}
            @foreach($salaries as $key => $salary)
                <tr>
                    <td>{{ $key + 1 }}</td>

                    <td>{{ $salary->crew?->crew_id ?? 'N/A' }}</td>

                    <td>
                        {{ $salary->crew?->full_name
                            ?? $salary->crew?->name
                            ?? 'N/A' }}
                    </td>

                    <td>{{ $salary->vessel?->name ?? 'N/A' }}</td>

                    <td>{{ number_format($salary->basic_salary ?? 0, 2) }}</td>
                    <td>{{ number_format($salary->allowance ?? 0, 2) }}</td>
                    <td>{{ number_format($salary->bonus ?? 0, 2) }}</td>
                    <td>{{ number_format($salary->overtime ?? 0, 2) }}</td>
                    <td>{{ number_format($salary->gross_salary ?? 0, 2) }}</td>
                    <td>{{ number_format($salary->deduction ?? 0, 2) }}</td>
                    <td>{{ number_format($salary->net_salary ?? 0, 2) }}</td>
                    <td>{{ number_format($salary->paid_amount ?? 0, 2) }}</td>

                    <td>
                        {{ number_format(
                            max(0, ($salary->net_salary ?? 0) - ($salary->paid_amount ?? 0)),
                            2
                        ) }}
                    </td>

                    <td>{{ $salary->currency ?? 'N/A' }}</td>

                    <td>{{ ucfirst($salary->status ?? 'N/A') }}</td>
                </tr>
            @endforeach

            {{-- Grand Total --}}
            <tr class="total-row">
                <td colspan="4">GRAND TOTAL</td>

                <td>{{ number_format($total['basic_salary'], 2) }}</td>
                <td>{{ number_format($total['allowance'], 2) }}</td>
                <td>{{ number_format($total['bonus'], 2) }}</td>
                <td>{{ number_format($total['overtime'], 2) }}</td>
                <td>{{ number_format($total['gross_salary'], 2) }}</td>
                <td>{{ number_format($total['deduction'], 2) }}</td>
                <td>{{ number_format($total['net_salary'], 2) }}</td>
                <td>{{ number_format($total['paid_amount'], 2) }}</td>
                <td>{{ number_format($total['due_amount'], 2) }}</td>
                <td colspan="2"></td>
            </tr>

        </tbody>
    </table>

</body>
</html>
