@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h6>Add Service</h6>
            <form method="POST" action="{{ route('services.store') }}">@csrf
                <input name="name" class="form-control mb-2" placeholder="Service name">
                <input name="price" type="number" step="0.01" class="form-control mb-2" placeholder="Price">
                <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
                <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked><label class="form-check-label">Active</label></div>
                <button class="btn btn-primary">Save</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-header">Services</div><div class="table-responsive">
            <table class="table table-sm mb-0"><thead><tr><th>Name</th><th>Price</th><th>Status</th><th></th></tr></thead><tbody>
            @foreach($services as $service)
                <tr><td>{{ $service->name }}</td><td>KES {{ number_format($service->price,2) }}</td><td>{{ $service->is_active ? 'Active' : 'Inactive' }}</td>
                    <td><form method="POST" action="{{ route('services.destroy',$service) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
            @endforeach
            </tbody></table></div></div>
        <div class="mt-2">{{ $services->links() }}</div>
    </div>
</div>
@endsection
