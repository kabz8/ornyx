<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt {{ $order->order_number }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap');
        body { font-family: "DM Sans", "Segoe UI", Arial, sans-serif; color: #000; margin: 0; background: #fff; }
        .receipt { width: 220px; margin: 0 auto; padding: 10px 10px 12px; font-size: 11px; line-height: 1.38; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 2px 0; }
        .strong { font-weight: 700; }
        .meta { font-size: 10px; }
        .totals td { padding: 1px 0; }
        .totals tr:last-child td { padding-top: 4px; }
        .marketing {
            margin-top: 6px;
            padding: 6px 7px;
            border: 1px dashed #111;
            border-radius: 6px;
            font-size: 10px;
            line-height: 1.45;
        }
        @media print {
            @page { size: 58mm auto; margin: 0; }
            .no-print { display: none; }
            body { background: #fff; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        @php
            $shopName = \App\Models\Setting::getValue('shop_name', 'Ornyx Perfumes');
            $phone = \App\Models\Setting::getValue('phone_number', '');
            $address = \App\Models\Setting::getValue('address', 'Gikambura, Kikuyu along Dagoretti Road near Jaza Supermarket');
            $footer = \App\Models\Setting::getValue('receipt_footer_text', 'Thank you for visiting Ornyx Perfumes.');
            $marketing = \App\Models\Setting::getValue('receipt_marketing_text', 'Thank you for partnering with Ornyx Perfumes to make you smell exquisite.');
            $tillNumber = \App\Models\Setting::getValue('till_number', '3306381');
            $logo = \App\Models\Setting::getValue('logo', '');
            $defaultLogo = asset('branding/orynx-logo.png');
        @endphp
        <div class="center">
            <img src="{{ $logo ? asset('storage/'.$logo) : $defaultLogo }}" style="max-width:200px;max-height:72px;object-fit:contain;">
        </div>
        <div class="center strong">{{ $shopName }}</div>
        <div class="center meta">{{ $phone }}</div>
        <div class="center meta">{{ $address }}</div>
        <div class="center meta">Till No: {{ $tillNumber }}</div>
        <div class="line"></div>
        <div class="meta">Receipt No: {{ $order->order_number }}</div>
        <div class="meta">You were served by: {{ auth()->user()->name ?? ($order->user->name ?? 'Cashier') }}</div>
        <div class="meta">Date: {{ $order->created_at->format('d M Y H:i') }}</div>
        <div class="line"></div>
        <table>
            @foreach($order->items as $item)
                <tr><td colspan="2">{{ $item->product_name_snapshot }}</td></tr>
                <tr>
                    <td>{{ $item->quantity }} x {{ number_format($item->unit_price,2) }}</td>
                    <td style="text-align:right">{{ number_format($item->line_total,2) }}</td>
                </tr>
            @endforeach
        </table>
        <div class="line"></div>
        <table class="totals">
            <tr><td>Subtotal</td><td style="text-align:right">{{ number_format($order->subtotal,2) }}</td></tr>
            <tr><td>Tax</td><td style="text-align:right">{{ number_format($order->tax_amount,2) }}</td></tr>
            <tr><td class="strong">Total</td><td style="text-align:right" class="strong">{{ number_format($order->total_amount,2) }}</td></tr>
            <tr><td>Paid</td><td style="text-align:right">{{ number_format($order->amount_paid,2) }}</td></tr>
            <tr><td>Change</td><td style="text-align:right">{{ number_format($order->change_amount,2) }}</td></tr>
        </table>
        <div class="line"></div>
        <div class="center meta">Payment: {{ strtoupper($order->payment_method) }}</div>
        <div class="marketing center">{{ $marketing }}</div>
        <div class="center meta" style="margin-top:5px;">{{ $footer }}</div>
    </div>
    <div class="no-print center" style="margin-top:10px;">
        <a href="{{ route('orders.show',$order) }}">Back</a>
    </div>
</body>
</html>
