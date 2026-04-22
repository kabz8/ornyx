@extends('layouts.app')
@section('content')
<h5>Edit User</h5>
<form method="POST" action="{{ route('users.update',$user) }}">@csrf @method('PUT')
<input class="form-control mb-2" name="name" value="{{ old('name',$user->name) }}">
<input class="form-control mb-2" name="email" value="{{ old('email',$user->email) }}">
<select class="form-select mb-2" name="role"><option value="cashier" {{ $user->role === 'cashier' ? 'selected':'' }}>Cashier</option><option value="admin" {{ $user->role === 'admin' ? 'selected':'' }}>Admin</option></select>
<input class="form-control mb-2" type="password" name="password" placeholder="New Password (optional)">
<input class="form-control mb-2" type="password" name="password_confirmation" placeholder="Confirm Password">
<div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }}><label class="form-check-label">Active</label></div>
<button class="btn btn-primary">Update</button>
</form>
<form method="POST" action="{{ route('users.destroy',$user) }}" class="mt-2">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button></form>
@endsection
