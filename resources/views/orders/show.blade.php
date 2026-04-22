@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>{{ $order->order_number }}</h5>
    <a class="btn btn-sm btn-outline-dark" href="{{ route('orders.receipt',$order) }}">Print Receipt</a>
</div>
<div class="card">
    <div class="card-body">
        <p><strong>Cashier:</strong> {{ $order->user->name }}</p>
        <p><strong>Payment:</strong> {{ strtoupper($order->payment_method) }}</p>
        <p><strong>Total:</strong> KES {{ number_format($order->total_amount,2) }}</p>
        <table class="table table-sm">
            <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
            <tbody>
            @foreach($order->items as $item)
                <tr><td>{{ $item->product_name_snapshot }}</td><td>{{ $item->quantity }}</td><td>{{ number_format($item->unit_price,2) }}</td><td>{{ number_format($item->line_total,2) }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
