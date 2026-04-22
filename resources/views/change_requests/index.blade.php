@extends('layouts.app')
@section('content')
<h5>My Change Requests</h5>
<p class="text-muted small mb-3">Submit update requests for admin approval. Nothing changes in inventory or pricing until approved.</p>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Request Price Update</div>
            <div class="card-body">
                <form method="POST" action="{{ route('change-requests.store-price') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Product</label>
                        <select class="form-select" name="product_id" required>
                            <option value="">Select product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} (KES {{ number_format($product->price,2) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Requested Price</label>
                        <input type="number" step="0.01" min="0" class="form-control" name="requested_price" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason/Note</label>
                        <textarea class="form-control" name="request_note" rows="2" placeholder="Why this change is needed"></textarea>
                    </div>
                    <button class="btn btn-primary">Submit Request</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Request Stock Adjustment</div>
            <div class="card-body">
                <form method="POST" action="{{ route('change-requests.store-stock') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Product</label>
                        <select class="form-select" name="product_id" required>
                            <option value="">Select product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->stock_quantity }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Adjustment Type</label>
                        <select name="movement_type" class="form-select" required>
                            <option value="manual_addition">+ Add Stock</option>
                            <option value="manual_deduction">- Deduct Stock</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Quantity</label>
                        <input type="number" min="1" class="form-control" name="quantity" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason/Note</label>
                        <textarea class="form-control" name="request_note" rows="2" placeholder="Why this change is needed"></textarea>
                    </div>
                    <button class="btn btn-primary">Submit Request</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">My Recent Requests</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Product</th>
                    <th>Status</th>
                    <th>Admin Note</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                    <tr>
                        <td>{{ $req->created_at->format('d M Y H:i') }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($req->type)) }}</td>
                        <td>{{ $req->product->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $req->status === 'approved' ? 'bg-success' : ($req->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ strtoupper($req->status) }}
                            </span>
                        </td>
                        <td>{{ $req->review_note ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">No requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-2">{{ $requests->links() }}</div>
@endsection

