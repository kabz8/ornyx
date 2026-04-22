@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Orders</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Order No</th><th>Cashier</th><th>Total</th><th>Payment</th><th>Date</th><th></th></tr></thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->user->name ?? '-' }}</td>
                    <td>KES {{ number_format($order->total_amount,2) }}</td>
                    <td>{{ strtoupper($order->payment_method) }}</td>
                    <td>{{ $order->created_at }}</td>
                    <td><a href="{{ route('orders.show',$order) }}">Details</a></td>
                </tr>
            @empty <tr><td colspan="6">No orders found.</td></tr> @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
