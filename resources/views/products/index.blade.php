@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-2"><h5>Products</h5><a class="btn btn-sm btn-primary" href="{{ route('products.create') }}">Add</a></div>
<table class="table table-sm"><thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($products as $product)
<tr><td>{{ $product->name }}</td><td>{{ $product->category->name ?? '-' }}</td><td>KES {{ number_format($product->price,2) }}</td><td>{{ $product->stock_quantity }}</td><td>{{ $product->is_active ? 'Active' : 'Inactive' }}</td><td><a href="{{ route('products.edit',$product) }}">Edit</a></td></tr>
@endforeach
</tbody></table>
{{ $products->links() }}
@endsection
