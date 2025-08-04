<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        @font-face {
            font-family: 'scheherazade';
            src: url("{{ public_path('fonts/ScheherazadeNew-Medium.ttf') }}") format('truetype');
        }

        body {
            font-family: 'scheherazade', serif;
            font-size: 13pt;
            direction: rtl;
            margin: 20px;
        }

        .header {
            text-align: center;
            font-size: 18pt;
            font-weight: bold;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 8px;
            font-size: 13pt;
        }

        .info-table td:first-child {
            text-align: right;
        }

        .info-table td:last-child {
            text-align: left;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #444;
            padding: 8px;
            text-align: center;
        }

        .data-table th {
            background-color: #f2f2f2;
        }

    </style>
</head>

<body>

    <div class="header">فاکتور فروش</div>

    <table class="info-table" style="margin-bottom: 15px;">
        <tr>
            <td>شماره فاکتور: {{ $sell->factor_number }}</td>
            <td>تاریخ فروش: {{ jdate($sell->sell_date)->format('Y/m/d') }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>نام خریدار</th>
                <th>نام جنس</th>
                <th>تعداد</th>
                <th>قیمت واحد</th>
                <th>قیمت مجموع</th>
                <th>رسید</th>
                <th>الباقی</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $sell->customer->name }}</td>
                <td>{{ $sell->name }}</td>
                <td>{{ $sell->quantity }}{{ $sell->unit }}</td>
                <td>{{ number_format($sell->price) }} افغانی</td>
                <td>{{ number_format($sell->total_price) }} افغانی</td>
                <td>{{ number_format($sell->amount) }} افغانی</td>  
                <td>{{ number_format($sell->reminded) }} افغانی</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
