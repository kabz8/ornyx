@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h6>Create Invoice</h6>
            <form method="POST" action="{{ route('invoices.store') }}">@csrf
                <select name="customer_id" class="form-select mb-2"><option value="">Customer (optional)</option>@foreach(\App\Models\Customer::orderBy('name')->get() as $customer)<option value="{{ $customer->id }}">{{ $customer->name }}</option>@endforeach</select>
                <input type="date" name="invoice_date" class="form-control mb-2" value="{{ date('Y-m-d') }}">
                <input type="date" name="due_date" class="form-control mb-2">
                <input name="amount" type="number" step="0.01" min="0" class="form-control mb-2" placeholder="Amount">
                <select name="status" class="form-select mb-2"><option value="pending">Pending</option><option value="paid">Paid</option><option value="overdue">Overdue</option><option value="cancelled">Cancelled</option></select>
                <textarea name="notes" class="form-control mb-2" placeholder="Notes"></textarea>
                <button class="btn btn-primary">Save</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-header">Invoices</div><div class="table-responsive">
            <table class="table table-sm mb-0"><thead><tr><th>No</th><th>Customer</th><th>Date</th><th>Amount</th><th>Status</th><th></th></tr></thead><tbody>
            @foreach($invoices as $invoice)
                <tr><td>{{ $invoice->invoice_number }}</td><td>{{ $invoice->customer->name ?? '-' }}</td><td>{{ $invoice->invoice_date }}</td><td>KES {{ number_format($invoice->amount,2) }}</td><td>{{ ucfirst($invoice->status) }}</td>
                    <td><form method="POST" action="{{ route('invoices.destroy',$invoice) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
            @endforeach
            </tbody></table></div></div>
        <div class="mt-2">{{ $invoices->links() }}</div>
    </div>
</div>
@endsection
