<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Ankara {{ $sale->sale_no }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 13px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .invoice-box {
            max-width: 100%;
            margin: auto;
        }
        table {
            width: 100%;
            line-height: inherit;
            text-align: left;
            border-collapse: collapse;
        }
        table td {
            padding: 8px;
            vertical-align: top;
        }
        .header-table td {
            padding-bottom: 30px;
        }
        .company-title {
            font-size: 20px;
            font-weight: bold;
            color: #0d6efd;
        }
        .invoice-title {
            font-size: 22px;
            text-transform: uppercase;
            color: #666;
            font-weight: bold;
            text-align: right;
        }
        .details-table {
            margin-bottom: 30px;
        }
        .items-table {
            width: 100%;
            border: 1px solid #ddd;
            margin-bottom: 30px;
        }
        .items-table th {
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            font-weight: bold;
            padding: 8px;
            text-transform: uppercase;
            font-size: 11px;
        }
        .items-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }

        .summary-box {
            float: right;
            width: 40%;
            background: #f8f9fa;
            padding: 12px;
            border-radius: 5px;
        }
        .summary-row {
            margin-bottom: 6px;
        }
        .notes-box {
            float: left;
            width: 55%;
            padding: 10px;
            background: #fdfdfd;
            border-left: 3px solid #0d6efd;
        }
        .badge-success {
            color: #198754;
            font-weight: bold;
        }
        .badge-warning {
            color: #ffc107;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table class="header-table">
            <tr>
                <td>
                    <span class="company-title">JINA LA KAMPUNI YAKO</span><br>
                    S.L.P 1234, Dar es Salaam, Tanzania<br>
                    Simu: +255 712 345 678<br>
                    Barua Pepe: info@kampuni.co.tz<br>
                    TIN: 123-456-789
                </td>
                <td class="invoice-title">
                    ANKARA (INVOICE)<br>
                    <span style="font-size: 13px; color: #333; font-weight: normal;">
                        Namba: <strong>{{ $sale->sale_no }}</strong><br>
                        Tarehe: <strong>{{ date('d-M-Y', strtotime($sale->sale_date)) }}</strong><br>
                        Hali: <span class="{{ $sale->status === 'COMPLETED' ? 'badge-success' : 'badge-warning' }}">{{ $sale->status }}</span>
                    </span>
                </td>
            </tr>
        </table>

        <table class="details-table">
            <tr>
                <td>
                    <strong style="color: #666; font-size: 11px; text-transform: uppercase;">Imetolewa Kwa (Billed To):</strong><br>
                    <span style="font-size: 15px; font-weight: bold;">{{ $sale->customer->name ?? 'Mteja wa Kawaida' }}</span><br>
                    Simu: {{ $sale->customer->phone ?? 'Haipo' }}<br>
                    Barua Pepe: {{ $sale->customer->email ?? 'Haipo' }}<br>
                    Anwani: {{ $sale->customer->address ?? 'Tanzania' }}
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;" class="text-center">#</th>
                    <th style="width: 50%;">Maelezo ya Bidhaa</th>
                    <th style="width: 15%;" class="text-center">Ghala</th>
                    <th style="width: 10%;" class="text-center">Idadi</th>
                    <th style="width: 20%;" class="text-end">Bei ya Uza</th>
                    <th style="width: 20%;" class="text-end">Jumla</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $item->product->name ?? 'Bidhaa Isiyojulikana' }}</td>
                        <td class="text-center">{{ $item->warehouse->name ?? '-' }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">{{ number_format($item->selling_price, 2) }}</td>
                        <td class="text-end fw-bold">{{ number_format($item->subtotal, 2) }} TZS</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="width: 100%; margin-top: 20px;">
            @if($sale->notes)
                <div class="notes-box">
                    <strong style="font-size: 12px; color: #555;">Maelezo ya Ziada (Notes):</strong>
                    <p style="margin: 5px 0 0 0; color: #666; white-space: pre-line;">{{ $sale->notes }}</p>
                </div>
            @endif

            <div class="summary-box">
                <table style="width: 100%;">
                    <tr>
                        <td style="padding: 4px 0;" class="text-dark">Subtotal:</td>
                        <td style="padding: 4px 0;" class="text-end fw-bold">{{ number_format($sale->total_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0;" class="text-dark">Kodi (VAT):</td>
                        <td style="padding: 4px 0; color: #dc3545;" class="text-end fw-bold">+ {{ number_format($sale->tax, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0; padding-bottom: 8px; border-bottom: 1px solid #ddd;" class="text-dark">Punguzo:</td>
                        <td style="padding: 4px 0; padding-bottom: 8px; border-bottom: 1px solid #ddd; color: #198754;" class="text-end fw-bold">- {{ number_format($sale->discount, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="padding-top: 8px; font-size: 14px;" class="fw-bold">Grand Total:</td>
                        <td style="padding-top: 8px; font-size: 14px; color: #0d6efd;" class="text-end fw-bold">{{ number_format($sale->grand_total, 2) }} TZS</td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="clear: both;"></div>

        <div style="text-align: center; color: #999; font-size: 11px; margin-top: 60px; border-top: 1px dashed #ddd; padding-top: 10px;">
            Asante kwa kufanya biashara nasi! Mzigo ukishatoka ghalani haurudishwi.
        </div>
    </div>
</body>
</html>
