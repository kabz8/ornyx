@extends('layouts.app')
@section('content')
<h5>Create Product</h5>
<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
    @php($buttonLabel = 'Save Product')
    @include('products._form', ['product' => new \App\Models\Product()])
</form>
@endsection
