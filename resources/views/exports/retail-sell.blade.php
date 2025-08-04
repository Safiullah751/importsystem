<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاکتور {{ $sale->invoice_number }}</title>
    <style>
        @font-face {
            font-family: 'scheherazade';
            src: url("{{ storage_path('fonts/ScheherazadeNew-Medium.ttf') }}") format('truetype');
        }

        body {
            font-family: 'scheherazade', DejaVu Sans, sans-serif;
            font-size: 13pt;
            direction: rtl;
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>فاکتور شماره: {{ $sale->invoice_number }}</h2>
    <p>نوع فروش: {{ $sale->sale_type === 'retail' ? 'پرچون' : 'عمده' }}</p>
    <table>
        <thead>
            <tr>
                <th>نام</th>
                <th>بارکد</th>
                <th>تعداد</th>
                <th>قیمت</th>
                <th>مجموع</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
                <tr>
                    <td>{{ optional($item->warehouse)->name ?? '-' }}</td>
                    <td>{{ optional($item->warehouse)->barcode ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price_per_unit) }}</td>
                    <td>{{ number_format($item->total_price) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <h3>جمع کل: {{ number_format($sale->total_price) }} تومان</h3>
</body>
</html>
