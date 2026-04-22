@extends('layouts.app')

@section('content')
<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card"><div class="card-body"><small>Today Sales</small><h4>KES {{ number_format($todaySales,2) }}</h4></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><small>Orders Today</small><h4>{{ $todayOrders }}</h4></div></div></div>
    <div class="col-md-6"><div class="card"><div class="card-body"><small>Low Stock</small><h6>{{ $lowStockProducts->count() }} products</h6></div></div></div>
</div>

@if($adminStats)
<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><small>Monthly Net Profit</small><h5>KES {{ number_format($adminStats['monthlyNetProfit'],2) }}</h5></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><small>Monthly Purchases</small><h5>KES {{ number_format($adminStats['monthlyPurchases'],2) }}</h5></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><small>Monthly Expenses</small><h5>KES {{ number_format($adminStats['monthlyExpenses'],2) }}</h5></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><small>Monthly Sales</small><h5>KES {{ number_format($adminStats['monthlySales'],2) }}</h5></div></div></div>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-3"><a class="text-decoration-none" href="{{ route('services.index') }}"><div class="card"><div class="card-body d-flex justify-content-between"><span>Service Management</span><strong>{{ $adminStats['servicesCount'] }}</strong></div></div></a></div>
    <div class="col-md-3"><a class="text-decoration-none" href="{{ route('invoices.index') }}"><div class="card"><div class="card-body d-flex justify-content-between"><span>Invoicing</span><strong>{{ $adminStats['invoicesCount'] }}</strong></div></div></a></div>
    <div class="col-md-3"><a class="text-decoration-none" href="{{ route('customers.index') }}"><div class="card"><div class="card-body d-flex justify-content-between"><span>Customers</span><strong>{{ $adminStats['customersCount'] }}</strong></div></div></a></div>
    <div class="col-md-3"><a class="text-decoration-none" href="{{ route('suppliers.index') }}"><div class="card"><div class="card-body d-flex justify-content-between"><span>Suppliers</span><strong>{{ $adminStats['suppliersCount'] }}</strong></div></div></a></div>
</div>
@endif

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Recent Orders</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>#</th><th>Cashier</th><th>Total</th><th></th></tr></thead>
                    <tbody>
                    @forelse($recentOrders as $order)
                        <tr><td>{{ $order->order_number }}</td><td>{{ $order->user->name ?? '-' }}</td><td>KES {{ number_format($order->total_amount,2) }}</td><td><a href="{{ route('orders.show',$order) }}">View</a></td></tr>
                    @empty <tr><td colspan="4">No orders.</td></tr> @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Top Products</div>
            <ul class="list-group list-group-flush">
                @foreach($topProducts as $product)
                    <li class="list-group-item d-flex justify-content-between"><span>{{ $product->name }}</span><span>{{ (int) $product->order_items_sum_quantity }}</span></li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
