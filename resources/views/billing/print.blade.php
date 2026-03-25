<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill - {{ $labOrder->bill_no }}</title>
    <style>
        body { font-family: 'Poppins', sans-serif; font-size: 12px; color: #333; margin: 0; padding: 40px; }
        .bill-container { max-width: 800px; margin: auto; border: 1px solid #eee; padding: 30px; border-radius: 10px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #f05216; padding-bottom: 20px; margin-bottom: 20px; }
        .hospital-info h1 { margin: 0; font-size: 24px; color: #f05216; }
        .hospital-info p { margin: 2px 0; opacity: 0.7; }
        .bill-title { text-align: right; }
        .bill-title h2 { margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 2px; }

        .info-grid { display: grid; grid-template-cols: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .info-box h3 { font-size: 10px; text-transform: uppercase; color: #999; margin-bottom: 5px; }
        .info-box p { margin: 0; font-weight: bold; font-size: 13px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { text-align: left; background: #f9f9f9; padding: 12px; border-bottom: 2px solid #f05216; text-transform: uppercase; font-size: 10px; color: #666; }
        td { padding: 12px; border-bottom: 1px solid #eee; font-size: 12px; }

        .totals { float: right; width: 250px; }
        .total-row { display: flex; justify-content: space-between; padding: 8px 0; }
        .total-row.grand { border-top: 2px solid #333; margin-top: 10px; padding-top: 15px; font-weight: 900; font-size: 16px; color: #f05216; }

        .footer { clear: both; margin-top: 60px; text-align: center; border-t: 1px solid #eee; pt-20; opacity: 0.5; font-size: 10px; }

        @media print {
            body { padding: 0; }
            .bill-container { border: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="bill-container">
        <div class="header">
            <div class="hospital-info">
                <h1>LIS</h1>
                <p>Kathmandu, Nepal | +977 01-55566677</p>
                <p>PAN No: 123456789</p>
            </div>
            <div class="bill-title">
                <h2>Invoice / Bill</h2>
                <p># {{ $labOrder->bill_no }}</p>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <h3>Patient Details</h3>
                <p>{{ $labOrder->patient->name }}</p>
                <p>{{ $labOrder->patient->uhid }} | {{ $labOrder->patient->age }} / {{ $labOrder->patient->gender }}</p>
            </div>
            <div class="info-box" style="text-align: right;">
                <h3>Bill Date</h3>
                <p>{{ $labOrder->bill_date->format('d M, Y | h:i A') }}</p>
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

        <div class="totals">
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
