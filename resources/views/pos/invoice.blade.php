<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>فاتورة بيع #{{ $sale->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; direction: rtl; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        h2, h4 { margin: 0; }
        .totals { margin-top: 10px; text-align: right; }
    </style>
</head>
<body>
    <h2>فاتورة بيع</h2>
    <h4>رقم الفاتورة: #{{ $sale->id }}</h4>
    <h4>تاريخ: {{ $sale->created_at->format('Y-m-d H:i') }}</h4>

    <table>
        <thead>
            <tr>
                <th>المنتج</th>
                <th>الكمية</th>
                <th>السعر</th>
                <th>المجموع</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->price, 2) }}$</td>
                <td>{{ number_format($item->price * $item->quantity, 2) }}$</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <p>المجموع: {{ number_format($sale->total, 2) }}$</p>
        <p>طريقة الدفع: {{ ucfirst($sale->payment_method) }}</p>
    </div>
</body>
</html>
