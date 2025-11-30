@extends('layouts.app')

@section('content')
    <h2>Product Detail</h2>
    <table class="table">
        <tr><th>SKU</th><td>{{ $product->sku }}</td></tr>
        <tr><th>Name</th><td>{{ $product->name }}</td></tr>
        <tr><th>Stock</th><td>{{ $product->stock }}</td></tr>
        <tr><th>Description</th><td>{{ $product->description }}</td></tr>
    </table>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
@endsection
