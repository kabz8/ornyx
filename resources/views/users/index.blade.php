@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-2"><h5>Users</h5><a class="btn btn-sm btn-primary" href="{{ route('users.create') }}">Add User</a></div>
<table class="table table-sm"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($users as $user)
<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role }}</td><td>{{ $user->is_active ? 'Active' : 'Inactive' }}</td><td><a href="{{ route('users.edit',$user) }}">Edit</a></td></tr>
@endforeach
</tbody></table>
{{ $users->links() }}
@endsection
