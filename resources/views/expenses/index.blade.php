@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h6>Add Expense</h6>
            <form method="POST" action="{{ route('expenses.store') }}">@csrf
                <input type="date" name="expense_date" class="form-control mb-2" value="{{ date('Y-m-d') }}">
                <input name="title" class="form-control mb-2" placeholder="Title">
                <input name="category" class="form-control mb-2" placeholder="Category">
                <input name="amount" type="number" step="0.01" class="form-control mb-2" placeholder="Amount">
                <textarea name="notes" class="form-control mb-2" placeholder="Notes"></textarea>
                <button class="btn btn-primary">Save</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-header">Expenses</div><div class="table-responsive">
            <table class="table table-sm mb-0"><thead><tr><th>Date</th><th>Title</th><th>Amount</th><th></th></tr></thead><tbody>
            @foreach($expenses as $expense)
                <tr><td>{{ $expense->expense_date }}</td><td>{{ $expense->title }}</td><td>KES {{ number_format($expense->amount,2) }}</td>
                    <td><form method="POST" action="{{ route('expenses.destroy',$expense) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
            @endforeach
            </tbody></table></div></div>
        <div class="mt-2">{{ $expenses->links() }}</div>
    </div>
</div>
@endsection
