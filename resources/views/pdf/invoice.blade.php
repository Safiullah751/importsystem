<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
</head>

<body>
    <div class="invoice-container">
        <!-- برند -->
        <div class="branding">
            شرکت تجارتی حبیب یونس
        </div>

        <!-- اطلاعات تماس و آدرس -->
        <table class="contact-info" role="presentation" aria-label="اطلاعات تماس و آدرس">
            <tr>
                <td class="address">
                    <strong>آدرس:</strong> هرات - سی متره - باغ آزادی
                </td>
                <td class="phones">
                    <strong>شماره‌های تماس:</strong> 0797050890 - 0788504312
                </td>
            </tr>
        </table>

        <!-- شماره فاکتور و تاریخ -->
        <table class="header-table" role="presentation" aria-label="اطلاعات فاکتور">
            <tr>
                <td class="right">
                    نمبر فاکتور: {{ $sale->invoice_number }}
                </td>
                <td class="left">
                    تاریخ: {{ jdate($sale->created_at)->format('Y/m/d') }}
                </td>
            </tr>
        </table>

        <!-- خریدار (فقط عمده) -->
        @if ($sale->sale_type === 'wholesale' && $sale->customer)
            <div class="customer">
                خریدار: {{ $sale->customer->name }}
            </div>
        @endif

        <!-- جدول محصولات -->
        <table class="product-table" role="table" aria-label="محصولات فاکتور">
            <thead>
                <tr>
                    <th>نام جنس</th>
                    <th>تعداد</th>
                    <th>قیمت واحد</th>
                    <th>مجموعه</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->items as $item)
                    <tr>
                        <td>{{ $item->warehouse->name ?? '-' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price_per_unit) }}</td>
                        <td>{{ number_format($item->total_price) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- جدول خلاصه فاکتور -->
        <table class="footer-table" role="table" aria-label="خلاصه فاکتور">
            <tbody>
                <tr>
                    <td class="label">جمع کل فاکتور:</td>
                    <td class="value">{{ number_format($sale->total_price) }}</td>
                </tr>

                @if ($sale->sale_type === 'wholesale')
                    <tr>
                        <td class="label">مبلغ دریافت شده:</td>
                        <td class="value">{{ number_format($sale->received_amount) }}</td>
                    </tr>
                    <tr>
                        <td class="label">باقیمانده:</td>
                        <td class="value">{{ number_format($sale->remaining_amount) }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</body>

</html>
