<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill - {{ $labOrder->bill_no }}</title>
    @php
        $lisBillFaces = '';
        foreach ([400, 600, 700] as $lisBillWeight) {
            try {
                $lisBillUrl = \Illuminate\Support\Facades\Vite::asset('resources/fonts/poppins/poppins-v24-latin-' . $lisBillWeight . '.woff2');
                $lisBillFaces .= "@font-face{font-family:'Poppins';font-weight:{$lisBillWeight};src:url('{$lisBillUrl}') format('woff2')}";
            } catch (\Throwable $e) {}
        }
        // Devanagari subset so Nepali patient names print in Poppins too.
        try {
            $lisBillDev = \Illuminate\Support\Facades\Vite::asset('resources/fonts/poppins/poppins-v24-devanagari-400.woff2');
            $lisBillFaces .= "@font-face{font-family:'Poppins';font-weight:400;unicode-range:U+0900-097F,U+200C-200D,U+20B9;src:url('{$lisBillDev}') format('woff2')}";
        } catch (\Throwable $e) {}
    @endphp
    @if($lisBillFaces !== '')
    <style>{!! $lisBillFaces !!}</style>
    @endif
    <style>
        body { font-family: 'Poppins', sans-serif; font-size: 12px; color: #333; margin: 0; padding: 40px; }
        .bill-container { max-width: 800px; margin: auto; border: 1px solid #eee; padding: 30px; border-radius: 10px; }
        .bill-number { text-align: center; font-size: 13px; font-weight: bold; color: #475569; margin: -6px 0 24px; }

        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .info-box h3 { font-size: 10px; text-transform: uppercase; color: #999; margin-bottom: 5px; }
        .info-box p { margin: 0; font-weight: bold; font-size: 13px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { text-align: left; background: #f9f9f9; padding: 12px; border-bottom: 2px solid #f05216; text-transform: uppercase; font-size: 10px; color: #666; }
        td { padding: 12px; border-bottom: 1px solid #eee; font-size: 12px; }

        .totals { float: right; width: 250px; }
        .total-row { display: flex; justify-content: space-between; padding: 8px 0; }
        .total-row.grand { border-top: 2px solid #333; margin-top: 10px; padding-top: 15px; font-weight: 900; font-size: 16px; color: #f05216; }

        .footer { clear: both; margin-top: 60px; text-align: center; border-top: 1px solid #eee; padding-top: 20px; opacity: 0.5; font-size: 10px; }

        @media print {
            body { padding: 0; }
            .bill-container { border: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="bill-container">
        @include('pdf.partials.brand-header', ['docTitle' => 'Invoice / Bill'])
        <div class="bill-number"># {{ $labOrder->bill_no }}</div>

        <div class="info-grid">
            <div class="info-box">
                <h3>Patient Details</h3>
                <p>{{ $labOrder->patient->name }}</p>
                <p>{{ $labOrder->patient->uhid }} | {{ $labOrder->patient->age }} / {{ $labOrder->patient->gender }}</p>
            </div>
            <div class="info-box" style="text-align: right;">
                <h3>Bill Date</h3>
                <p>{{ optional($labOrder->bill_date)->format('d M, Y | h:i A') ?? optional($labOrder->created_at)->format('d M, Y | h:i A') }}</p>
                <p>Referred By: {{ $labOrder->referred_by }}</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>S.N.</th>
                    <th>Investigation Description</th>
                    <th style="text-align: right;">Price (NPR)</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($labOrder->samples as $index => $sample)
                    @php $price = $sample->test->default_price ?? 0; $total += $price; @endphp
                    <tr>
                        <td width="50">{{ $index + 1 }}</td>
                        <td>{{ $sample->test->name }}</td>
                        <td style="text-align: right;">{{ number_format($price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="display: flex; gap: 20px; align-items: flex-start; margin-bottom: 30px;">
            <div class="totals" style="float: none; flex: 1;">
            <div class="total-row">
                <span>Sub Total:</span>
                <span>Rs. {{ number_format($total, 2) }}</span>
            </div>
            <div class="total-row">
                <span>Tax (0%):</span>
                <span>Rs. 0.00</span>
            </div>
            <div class="total-row grand">
                <span>Amount Payable:</span>
                <span>Rs. {{ number_format($total, 2) }}</span>
            </div>
        </div>

        <div style="text-align: right; flex: 0 0 200px;">
            <div style="font-size: 11px; font-weight: bold; margin-top: 6px;">
                @if(($labOrder->payment_status ?? 'Pending') === 'Paid')
                    PAID IN CASH
                @else
                    <span style="color: #b45309;">PENDING</span> · {{ $labOrder->payment_method ?? 'Cash' }}
                @endif
            </div>
        </div>
    </div>

    @if(!empty($portal['username']))
    <div style="margin-bottom: 20px; border: 1.5px dashed #f05216; border-radius: 8px; padding: 12px 16px; background: #fffaf6;">
        <div style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #f05216; margin-bottom: 6px;">
            View Your Report Online — Portal Login
        </div>
        <div style="display: flex; gap: 40px; font-size: 12px;">
            <div><span style="color: #999;">Username:</span> <b>{{ $portal['username'] }}</b></div>
            <div><span style="color: #999;">Password:</span> <b>{{ $portal['password'] }}</b></div>
        </div>
        <div style="font-size: 9px; color: #94a3b8; margin-top: 6px;">
            Log in at the patient portal to view and download your lab report.
        </div>
    </div>
    @endif

    <div style="clear: both;"></div>

        <div class="footer">
            <p>This is a computer generated bill and does not require a physical signature.</p>
            <p>Thank you for choosing LIS.</p>
        </div>
    </div>

    <div class="no-print" style="position: fixed; bottom: 20px; right: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #f05216; color: white; border: none; border-radius: 5px; cursor: pointer;">Print Again</button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #eee; color: #333; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">Close Window</button>
    </div>
</body>
</html>
