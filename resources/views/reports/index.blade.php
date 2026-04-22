@extends('layouts.app')
@section('content')
<h5>Reports</h5>
<form class="row g-2 mb-3">
    <div class="col-auto"><input type="date" name="from" value="{{ $from }}" class="form-control"></div>
    <div class="col-auto"><input type="date" name="to" value="{{ $to }}" class="form-control"></div>
    <div class="col-auto"><button class="btn btn-primary">Filter</button></div>
</form>
<div class="row g-3 mb-3">
    <div class="col-md-6"><div class="card"><div class="card-body">Sales: <strong>KES {{ number_format($totalSales,2) }}</strong></div></div></div>
    <div class="col-md-6"><div class="card"><div class="card-body">Orders: <strong>{{ $ordersCount }}</strong></div></div></div>
    <div class="col-md-6"><div class="card"><div class="card-body">Purchases Cost: <strong>KES {{ number_format($totalPurchases,2) }}</strong></div></div></div>
    <div class="col-md-6"><div class="card"><div class="card-body">Expenses: <strong>KES {{ number_format($totalExpenses,2) }}</strong></div></div></div>
    <div class="col-md-6"><div class="card"><div class="card-body">Gross Profit: <strong>KES {{ number_format($grossProfit,2) }}</strong></div></div></div>
    <div class="col-md-6"><div class="card"><div class="card-body">Net Profit: <strong>KES {{ number_format($netProfit,2) }}</strong></div></div></div>
</div>
<div class="row g-3">
    <div class="col-md-6"><div class="card"><div class="card-header">Payment Summary</div><ul class="list-group list-group-flush">@foreach($paymentSummary as $row)<li class="list-group-item d-flex justify-content-between"><span>{{ strtoupper($row->payment_method) }}</span><span>{{ $row->cnt }} | KES {{ number_format($row->amount,2) }}</span></li>@endforeach</ul></div></div>
    <div class="col-md-6"><div class="card"><div class="card-header">Low Stock</div><ul class="list-group list-group-flush">@foreach($lowStock as $p)<li class="list-group-item d-flex justify-content-between"><span>{{ $p->name }}</span><span>{{ $p->stock_quantity }}</span></li>@endforeach</ul></div></div>
</div>
<div class="row g-3 mt-1">
    <div class="col-md-3"><div class="card"><div class="card-body d-flex justify-content-between"><span>Active Services</span><strong>{{ $servicesCount }}</strong></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body d-flex justify-content-between"><span>Invoices</span><strong>{{ $invoicesCount }}</strong></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body d-flex justify-content-between"><span>Customers</span><strong>{{ $customersCount }}</strong></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body d-flex justify-content-between"><span>Suppliers</span><strong>{{ $suppliersCount }}</strong></div></div></div>
</div>
@endsection
