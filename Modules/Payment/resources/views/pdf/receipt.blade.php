<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Receipt - {{ $payment->reference_no ?: $payment->public_id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #18181b;
            margin: 32px;
        }
        h1 {
            font-size: 20px;
            margin: 0 0 4px 0;
            color: #111827;
        }
        h2 {
            font-size: 12px;
            margin: 0 0 8px 0;
            color: #374151;
        }
        p {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        th, td {
            padding: 7px 8px;
            border: 1px solid #d4d4d8;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f4f4f5;
            font-weight: bold;
            width: 30%;
        }
        .muted {
            color: #6b7280;
        }
        .right {
            text-align: right;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border: 1px solid #15803d;
            border-radius: 3px;
            color: #15803d;
            font-weight: bold;
        }
        .total {
            font-size: 13px;
            font-weight: bold;
        }
        .footer {
            margin-top: 26px;
            border-top: 1px solid #d4d4d8;
            padding-top: 8px;
            color: #6b7280;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <table style="border: none; margin-bottom: 20px;">
        <tr>
            <td style="border: none;">
                <h1>Payment Receipt</h1>
                <p class="muted">{{ $payment->pg?->pg_name ?: 'PG Management' }}</p>
                <p class="muted">{{ $payment->pg?->address }}</p>
            </td>
            <td style="border: none;" class="right">
                <span class="badge">VERIFIED</span>
                <p class="muted">Receipt No: {{ $payment->public_id }}</p>
                <p class="muted">Reference: {{ $payment->reference_no ?: '—' }}</p>
            </td>
        </tr>
    </table>

    <h2>Payment Details</h2>
    <table>
        <tr>
            <th>Payment Date</th>
            <td>{{ $payment->payment_date?->format('d M Y') ?: '—' }}</td>
        </tr>
        <tr>
            <th>Amount</th>
            <td class="total">{{ number_format((float) $payment->amount, 2) }}</td>
        </tr>
        <tr>
            <th>Payment Method</th>
            <td>{{ $payment->payment_method ?: '—' }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>Verified</td>
        </tr>
        @if (! empty($payment->remarks))
            <tr>
                <th>Remarks</th>
                <td>{{ $payment->remarks }}</td>
            </tr>
        @endif
    </table>

    <h2>Billed To</h2>
    <table>
        <tr>
            <th>Tenant</th>
            <td>{{ $payment->tenant?->name ?: '—' }}</td>
        </tr>
        <tr>
            <th>Contact</th>
            <td>{{ $payment->tenant?->email ?: '—' }}{{ $payment->tenant?->phone ? ' / '.$payment->tenant->phone : '' }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td>{{ $payment->tenant?->address ?: '—' }}</td>
        </tr>
        <tr>
            <th>Room</th>
            <td>{{ $payment->room?->room_no ?: '—' }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>This is a system-generated receipt for a verified payment record.</p>
        <p>Generated on {{ $generatedAt->format('d M Y, h:i A') }}</p>
    </div>
</body>
</html>
