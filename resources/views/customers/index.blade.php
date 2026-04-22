@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h6>Add Customer</h6>
            <form method="POST" action="{{ route('customers.store') }}">@csrf
                <input name="name" class="form-control mb-2" placeholder="Name">
                <input name="phone" class="form-control mb-2" placeholder="Phone">
                <input name="email" class="form-control mb-2" placeholder="Email">
                <input name="address" class="form-control mb-2" placeholder="Address">
                <button class="btn btn-primary">Save</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-header">Customers</div><div class="table-responsive">
            <table class="table table-sm mb-0"><thead><tr><th>Name</th><th>Phone</th><th>Email</th><th></th></tr></thead><tbody>
            @foreach($customers as $customer)
                <tr><td>{{ $customer->name }}</td><td>{{ $customer->phone }}</td><td>{{ $customer->email }}</td>
                    <td><form method="POST" action="{{ route('customers.destroy',$customer) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
            @endforeach
            </tbody></table></div></div>
        <div class="mt-2">{{ $customers->links() }}</div>
    </div>
</div>
@endsection
