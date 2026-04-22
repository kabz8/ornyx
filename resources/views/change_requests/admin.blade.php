@extends('layouts.app')
@section('content')
<h5>Approval Center</h5>
<p class="text-muted small mb-3">Review and approve/reject update requests submitted by cashier/waiter users.</p>

<div class="card mb-4">
    <div class="card-header">Pending Requests</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Requested By</th>
                    <th>Type</th>
                    <th>Product</th>
                    <th>Details</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingRequests as $req)
                    <tr>
                        <td>{{ $req->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $req->requester->name ?? '-' }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($req->type)) }}</td>
                        <td>{{ $req->product->name ?? '-' }}</td>
                        <td class="small">
                            @if($req->type === 'price_update')
                                Current: KES {{ number_format($req->payload['current_price'] ?? 0, 2) }}<br>
                                Requested: KES {{ number_format($req->payload['requested_price'] ?? 0, 2) }}
                            @elseif($req->type === 'stock_adjustment')
                                {{ $req->payload['movement_type'] ?? '-' }} x {{ $req->payload['quantity'] ?? 0 }}
                            @endif
                            @if($req->request_note)
                                <div class="text-muted">Note: {{ $req->request_note }}</div>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('change-requests.approve', $req) }}" class="d-flex gap-1 mb-1">
                                @csrf
                                <input class="form-control form-control-sm" name="review_note" placeholder="Optional note">
                                <button class="btn btn-sm btn-success">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('change-requests.reject', $req) }}" class="d-flex gap-1">
                                @csrf
                                <input class="form-control form-control-sm" name="review_note" placeholder="Optional note">
                                <button class="btn btn-sm btn-danger">Reject</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">No pending requests.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mb-4">{{ $pendingRequests->links() }}</div>

<div class="card">
    <div class="card-header">Recently Reviewed</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Requested By</th>
                    <th>Type</th>
                    <th>Product</th>
                    <th>Status</th>
                    <th>Reviewed By</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentReviewed as $req)
                    <tr>
                        <td>{{ $req->updated_at->format('d M Y H:i') }}</td>
                        <td>{{ $req->requester->name ?? '-' }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($req->type)) }}</td>
                        <td>{{ $req->product->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $req->status === 'approved' ? 'bg-success' : 'bg-danger' }}">{{ strtoupper($req->status) }}</span>
                        </td>
                        <td>{{ $req->reviewer->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">No reviewed requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

