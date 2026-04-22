@extends('layouts.app')
@section('content')
<h5>Create User</h5>
<form method="POST" action="{{ route('users.store') }}">@csrf
<input class="form-control mb-2" name="name" placeholder="Name">
<input class="form-control mb-2" name="email" placeholder="Email">
<select class="form-select mb-2" name="role"><option value="cashier">Cashier</option><option value="admin">Admin</option></select>
<input class="form-control mb-2" type="password" name="password" placeholder="Password">
<input class="form-control mb-2" type="password" name="password_confirmation" placeholder="Confirm Password">
<div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked><label class="form-check-label">Active</label></div>
<button class="btn btn-primary">Save</button>
</form>
@endsection
