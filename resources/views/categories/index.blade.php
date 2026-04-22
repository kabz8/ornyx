@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-2"><h5>Categories</h5><a class="btn btn-sm btn-primary" href="{{ route('categories.create') }}">Add</a></div>
<table class="table table-sm"><thead><tr><th>Name</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($categories as $category)
<tr><td>{{ $category->name }}</td><td>{{ $category->is_active ? 'Active' : 'Inactive' }}</td><td><a href="{{ route('categories.edit',$category) }}">Edit</a></td></tr>
@endforeach
</tbody></table>
{{ $categories->links() }}
@endsection
