@extends('layouts.app')
@section('content')
<h5>Edit Category</h5>
<form method="POST" action="{{ route('categories.update',$category) }}">@csrf @method('PUT')
    <input class="form-control mb-2" name="name" value="{{ old('name',$category->name) }}">
    <input class="form-control mb-2" name="slug" value="{{ old('slug',$category->slug) }}">
    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }}><label class="form-check-label">Active</label></div>
    <button class="btn btn-primary">Update</button>
</form>
<form method="POST" action="{{ route('categories.destroy',$category) }}" class="mt-2">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
@endsection
