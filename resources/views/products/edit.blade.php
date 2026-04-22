@extends('layouts.app')
@section('content')
<h5>Edit Product</h5>
<form method="POST" action="{{ route('products.update',$product) }}" enctype="multipart/form-data">
    @method('PUT')
    @php($buttonLabel = 'Update Product')
    @include('products._form')
</form>
<form method="POST" action="{{ route('products.destroy',$product) }}" class="mt-2">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete/Archive</button></form>
@endsection
