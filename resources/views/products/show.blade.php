@extends('layouts.app')
@section('content')
<div class="card"><div class="card-body">
    <h5>{{ $product->name }}</h5>
    <p>Price: KES {{ number_format($product->price,2) }}</p>
    <p>Stock: {{ $product->stock_quantity }}</p>
    <p>{{ $product->description }}</p>
</div></div>
@endsection
