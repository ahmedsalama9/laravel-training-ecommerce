@extends('layout/app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Products</h3>
  <a href="{{ route('products.create') }}" class="btn btn-primary">Create Product</a>
</div>


  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-light text-center">
        <tr>
          <th>#</th>
          <th>Image</th>
          <th>Name</th>
          <th>Description</th>
          <th>Price</th>
          <th>Discount</th>
          <th>Stock</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($products as $product)
          <tr>
            <td>{{ $product->id }}</td>
      
            <td>
              @if ($product->productImage)
                <img src="{{ asset('storage/' . $product->productImage) }}" 
                     alt="Product image" 
                     class="img-thumbnail"
                     style="width: 100px; height: 100px; object-fit: cover;">
              @else
                <span class="text-muted">No image yet</span>
              @endif
            </td>
      
            <td>{{ $product->productName }}</td>
            <td class="small text-muted">{{ Str::limit($product->productDescription, 50) }}</td>
            <td>${{ $product->productPrice }}</td>
            <td>{{ $product->productDiscount }}%</td>
            <td>{{ $product->stockQuantity }}</td>
      
            <td class="text-center">
              <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-info text-white">View</a>
              <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
      
              <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
      
    </table>
  </div>


@endsection
