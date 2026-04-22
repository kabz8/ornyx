@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h6>Record Purchase</h6>
            <form method="POST" action="{{ route('purchases.store') }}">@csrf
                <select name="supplier_id" class="form-select mb-2"><option value="">Supplier (optional)</option>@foreach(\App\Models\Supplier::orderBy('name')->get() as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select>
                <input type="date" name="purchase_date" class="form-control mb-2" value="{{ date('Y-m-d') }}">
                <input name="item_name" class="form-control mb-2" placeholder="Item name">
                <input name="quantity" type="number" min="1" value="1" class="form-control mb-2">
                <input name="unit_cost" type="number" step="0.01" min="0" class="form-control mb-2" value="0">
                <textarea name="notes" class="form-control mb-2" placeholder="Notes"></textarea>
                <button class="btn btn-primary">Save</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-header">Purchases</div><div class="table-responsive">
            <table class="table table-sm mb-0"><thead><tr><th>Date</th><th>Item</th><th>Supplier</th><th>Total</th><th></th></tr></thead><tbody>
            @foreach($purchases as $purchase)
                <tr><td>{{ $purchase->purchase_date }}</td><td>{{ $purchase->item_name }}</td><td>{{ $purchase->supplier->name ?? '-' }}</td><td>KES {{ number_format($purchase->total_cost,2) }}</td>
                    <td><form method="POST" action="{{ route('purchases.destroy',$purchase) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
            @endforeach
            </tbody></table></div></div>
        <div class="mt-2">{{ $purchases->links() }}</div>
    </div>
</div>
@endsection
