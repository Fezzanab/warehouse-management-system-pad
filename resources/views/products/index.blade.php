@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Warehouse Inventory</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>SKU</th>
                <th>Name</th>
                <th>Stock</th>
                <th>Description</th>
                <th style="width: 180px">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->sku }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($product->description, 60) }}</td>
                    <td>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>

                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-secondary">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No products yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
