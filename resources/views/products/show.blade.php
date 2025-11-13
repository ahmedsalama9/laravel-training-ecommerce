
@extends('layout.app');
@section('content')
    
<div class="row g-4">

    <!-- Gallery -->
   
    <aside class="col-lg-5">
    <div class="card product-gallery">
    <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
    <div class="carousel-item ">
        <img src="{{asset('storage/'. $products->productImage)}}" class="d-block " alt="Product main image">
    </div>
  
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
    </button>
    </div>
    
    
    <div class="card-body">
    <div class="d-flex gap-2 justify-content-center">
    <img src="{{asset('storage/'.  $products->productImage)}}" class="img-thumbnail" style="width:96px;height:72px;object-fit:cover;cursor:pointer" data-bs-target="#productCarousel" data-bs-slide-to="0" aria-label="Slide 1">
    </div>
    </div>
    </div>
    </aside>
  
    <!-- Details -->
    <section class="col-lg-7">
    <h1 class="h3">{{$products->productName}}</h1>
    <div class="d-flex align-items-center mb-2">
    <div class="me-3">
    <span class="h4 mb-0">{{$products->productDiscount}}</span>
    <small class="text-muted ms-2"><del>{{$products->productPrice}}</del></small>
    <span class="badge badge-discount ms-3">Save 19%</span>
    </div>
    <div class="rating">
    <span class="me-1">★★★★★</span>
    <small class="text-muted">(125 reviews)</small>
    </div>
    </div>
    
    
    <p class="lead">{{$products->productDescription}}</p>
    
    
    <ul class="list-unstyled mb-3">
    <li><strong>Availability:</strong> <span class="text-success">({{$products->stockQuantity}}) In Stock</span></li>
    <li><strong>Shipping:</strong> Ships within 1 business day</li>
    </ul>
    
    
    <div class="product-actions d-flex align-items-center">
    <div class="input-group qty-input">
        <input type="number" class="form-control text-center" id="qty" value="1" min="1" aria-label="Quantity">
        <button class="btn btn-outline-secondary" type="button" id="btn-decrease">Add to Cart</button>
    
</div>

    @endsection