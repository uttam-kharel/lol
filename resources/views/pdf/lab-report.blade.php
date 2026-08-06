<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Laboratory Report</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }
        .report {
            padding: 18px 22px;
        }
        .patient-box {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px 12px;
            margin-bottom: 14px;
            background: #f8fafc;
        }
        .patient-box .name {
            font-size: 13px;
            font-weight: bold;
            color: #111827;
            margin-bottom: 4px;
        }
        .patient-grid {
            display: table;
            width: 100%;
        }
        .patient-grid .row {
            display: table-row;
        }
        .patient-grid .cell {
            display: table-cell;
            padding: 2px 10px 2px 0;
            font-size: 9.5px;
        }
        .patient-grid .cell .label {
            color: #64748b;
            text-transform: uppercase;
            font-size: 7.5px;
            letter-spacing: 1px;
            display: block;
        }
        .patient-grid .cell .value {
            font-weight: bold;
            color: #1f2937;
        }
        .results-title {
            background: #f05216;
            color: #ffffff;
            padding: 4px 10px;
            font-weight: bold;
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-radius: 4px 4px 0 0;
            margin-top: 10px;
        }
        table.results-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #e2e8f0;
            border-top: none;
            margin-bottom: 12px;
        }
        table.results-table th {
            background: #f1f5f9;
            text-align: left;
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            padding: 5px 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        table.results-table td {
            padding: 4px 8px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 9.5px;
        }
        table.results-table tr:last-child td { border-bottom: none; }
        .flag-high { color: #dc2626; font-weight: bold; }
        .flag-low  { color: #dc2626; font-weight: bold; }
        .flag-critical { color: #7f1d1d; font-weight: bold; }
        .insight-box {
            margin-top: 14px;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #f05216;
            border-radius: 4px;
            padding: 8px 12px;
            background: #f8fafc;
            font-size: 9px;
        }
        .insight-box strong { color: #f05216; text-transform: uppercase; font-size: 8px; letter-spacing: 1px; display: block; margin-bottom: 4px; }
        .insight-box p { margin: 4px 0 0; color: #334155; }
        .risk-pill {
            display: inline-block;
            padding: 1px 8px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .risk-critical { background: #fee2e2; color: #7f1d1d; }
        .risk-high { background: #fef3c7; color: #92400e; }
        .risk-moderate { background: #e0f2fe; color: #075985; }
        .risk-low, .risk-no-data { background: #dcfce7; color: #166534; }
        .footer {
            margin-top: 22px;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            display: table;
            width: 100%;
        }
        .footer .cell { display: table-cell; width: 50%; font-size: 9px; color: #475569; }
        .footer .cell .label { color: #94a3b8; text-transform: uppercase; font-size: 7px; letter-spacing: 1px; display: block; }
        .footer .cell .value { font-weight: bold; color: #1f2937; }
        .note {
            margin-top: 10px;
            text-align: center;
            color: #94a3b8;
            font-size: 7px;
            letter-spacing: 0.5px;
        }
        .page-number:after { content: counter(page); }
    </style>
</head>
<body>
    <div class="report">
        @include('pdf.partials.brand-header', ['docTitle' => 'Laboratory Investigation Report'])

        <div class="patient-box">
            <div class="name">{{ $patientName }}</div>
            <div class="patient-grid">
                <div class="row">
                    <div class="cell"><span class="label">Age / Gender</span><span class="value">{{ $ageGender }}</span></div>
                    <div class="cell"><span class="label">UHID</span><span class="value">{{ $uhid }}</span></div>
                    <div class="cell"><span class="label">Lab No.</span><span class="value">{{ $labNo }}</span></div>
                    <div class="cell"><span class="label">Bill No.</span><span class="value">{{ $billNo }}</span></div>
                </div>
                <div class="row">
                    <div class="cell"><span class="label">Referred By</span><span class="value">{{ $referredBy }}</span></div>
                    <div class="cell"><span class="label">Patient Type</span><span class="value">{{ $patientType }}</span></div>
                    <div class="cell"><span class="label">Collected</span><span class="value">{{ $collectedDate }}</span></div>
                    <div class="cell"><span class="label">Reported</span><span class="value">{{ $reportedDate }}</span></div>
                </div>
            </div>
        </div>

        @foreach($groups as $deptName => $params)
            <div class="results-title">{{ $deptName }}</div>
            <table class="results-table">
                <thead>
                    <tr><th style="width:45%">Test</th><th style="width:18%">Result</th><th style="width:12%">Units</th><th style="width:25%">Reference Range</th></tr>
                </thead>
                <tbody>
                    @php $currentTest = null; @endphp
                    @foreach($params as $p)
                        @if($currentTest !== $p['test_name'])
                            @php $currentTest = $p['test_name']; @endphp
                            <tr><td colspan="4" style="background:#f8fafc;font-weight:bold;font-size:9px;">{{ $currentTest }}</td></tr>
                        @endif
                        @if($p['is_header'])
                            <tr><td colspan="4"><i>{{ $p['param_name'] }}</i></td></tr>
                        @else
                            @php
                                $flagClass = match($p['flag']) {
                                    'High' => 'flag-high',
                                    'Low' => 'flag-low',
                                    'Critical High', 'Critical Low' => 'flag-critical',
                                    default => '',
                                };
                            @endphp
                            <tr>
                                <td style="padding-left:15px;">{{ $p['param_name'] }}</td>
                                <td class="{{ $flagClass }}">{{ $p['result'] }}</td>
                                <td>{{ $p['unit'] }}</td>
                                <td>{{ $p['ref'] }}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        @endforeach

        @if(!empty($outcomeText))
            <div class="insight-box">
                <strong>Analytical Outcome <span class="risk-pill risk-{{ strtolower($riskLevel ?? 'low') }}">{{ $riskLevel ?? 'Low' }} · {{ $riskScore ?? 0 }}/100</span></strong>
                <p>{{ $outcomeText }}</p>
            </div>
        @endif

        <div class="footer">
            <div class="cell">
                <span class="label">Reported By</span>
                <span class="value">{{ $reportedBy }}</span>
            </div>
            <div class="cell">
                <span class="label">Verified By</span>
                <span class="value">{{ $verifiedBy }}</span>
            </div>
        </div>

        <div class="note">This is a computer generated report and is valid without signature. | Page <span class="page-number"></span></div>
    </div>
</body>
</html>
