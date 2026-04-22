@extends('layouts.app')
@section('content')
<h5>Stock Management</h5>
<div class="row">
    <div class="col-lg-7">
        <table class="table table-sm">
            <thead><tr><th>Product</th><th>Stock</th><th>Adjust</th></tr></thead>
            <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->stock_quantity }}</td>
                    <td>
                        <form method="POST" action="{{ route('stock.adjust',$product) }}" class="d-flex gap-1">@csrf
                            <select name="movement_type" class="form-select form-select-sm"><option value="manual_addition">+ Add</option><option value="manual_deduction">- Deduct</option></select>
                            <input name="quantity" type="number" min="1" class="form-control form-control-sm" style="width:90px">
                            <input name="reason" class="form-control form-control-sm" placeholder="Reason">
                            <button class="btn btn-sm btn-primary">Save</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $products->links() }}
    </div>
    <div class="col-lg-5">
        <h6>Recent Movements</h6>
        <ul class="list-group">
            @foreach($movements as $m)
                <li class="list-group-item small">{{ $m->created_at }} - {{ $m->product->name ?? '-' }} ({{ $m->movement_type }}) {{ $m->previous_quantity }} -> {{ $m->new_quantity }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
