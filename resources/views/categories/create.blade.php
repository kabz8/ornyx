@extends('layouts.app')
@section('content')
<h5>Create Category</h5>
<form method="POST" action="{{ route('categories.store') }}">@csrf
    <input class="form-control mb-2" name="name" placeholder="Name">
    <input class="form-control mb-2" name="slug" placeholder="Slug (optional)">
    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked><label class="form-check-label">Active</label></div>
    <button class="btn btn-primary">Save</button>
</form>
@endsection
