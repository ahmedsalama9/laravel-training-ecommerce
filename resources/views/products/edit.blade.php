
@extends('layout.app');

@section('content')
    

<div class="container">
    <h3 class="mb-4">Edit Product</h3>
    <a href="{{route('products.index')}}" class="mb-5">Back to Products</a>
    
    <form class="card p-4 shadow-sm" enctype="multipart/form-data" method="POST" action="{{route('products.show', $product->id)}}">
        @csrf
        @method('PUT')

    <div class="mb-3">
    <label for="productName" class="form-label">Product Name</label>
    <input type="text" class="form-control" id="productName" name="productName"  value="{{$product->productName}}" required>
    </div>
    
    
    <div class="mb-3">
    <label for="productDescription" class="form-label">Description</label>
    <textarea class="form-control" id="productDescription" name="productDescription" rows="3" placeholder="Enter product description" required>{{$product->productDescription}}</textarea>
    </div>
    
    
    <div class="row mb-3">
    <div class="col-md-6">
    <label for="productPrice" class="form-label">Price ($)</label>
    <input type="number" class="form-control" id="productPrice" name="productPrice" min="0" step="0.01" placeholder="Enter price" value="{{$product->productPrice}}" required>
    </div>
    <div class="col-md-6">
    <label for="productDiscount" class="form-label">Discount (%)</label>
    <input type="number" class="form-control" id="productDiscount" name="productDiscount" min="0" max="100" step="0.1" placeholder="Optional" value="{{$product->productDiscount}}" required>
    </div>
    </div>
    
{{--     
    <div class="mb-3">
    <label for="productCategory" class="form-label">Category</label>
    <select class="form-select" id="productCategory" name="productCategory" required>
    <option selected disabled value="">Choose category...</option>
    <option value="electronics">Electronics</option>
    <option value="fashion">Fashion</option>
    <option value="home">Home & Kitchen</option>
    <option value="sports">Sports</option>
    </select>
    </div>
     --}}
    
  
     <div class="mb-3">
        <label for="productImage" class="form-label">Upload Image</label>
        <input class="form-control" type="file" id="productImage" name="productImage" accept="image/*" required>
        <div class="form-text">Accepted formats: JPG, PNG, or GIF (max 5MB).</div>
    </div> 
        
    
    
    <div class="mb-3">
    <label for="stockQuantity" class="form-label">Stock Quantity</label>
    <input type="number" class="form-control" id="stockQuantity" name="stockQuantity" min="1" placeholder="Enter available stock" value="{{$product->stockQuantity}}" required>
    </div>
    
    
   <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" id="featured" name="featured" value="{{$product->featured}}" >
    <label class="form-check-label" for="featured">Mark as featured product</label>
    </div> 
    
    
    <button class="btn btn-primary w-100">Update Product</button>


    
    </form>
    </div>
    @endsection
