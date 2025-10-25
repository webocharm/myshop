@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-5 fw-bold text-uppercase text-primary">Our Products</h2>
    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card product-card border-0 shadow-sm h-100">
                    <!-- Product Image -->
                    <div class="overflow-hidden rounded-top">
                        <img src="{{ asset('images/products/' . $product->image) }}" 
                             class="card-img-top product-img" 
                             alt="{{ $product->name }}">
                    </div>

                    <!-- Product Info -->
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold text-dark">{{ $product->name }}</h5>
                        <p class="card-text text-muted small mb-2">
                            {{ Str::limit($product->description, 60) }}
                        </p>
                        <p class="text-success fw-semibold fs-5 mb-3">${{ number_format($product->price, 2) }}</p>

                        <!-- Buttons -->
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm px-4">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </form>

                        <a href="{{ route('cart.index') }}" 
                           target="_blank" 
                           class="btn btn-outline-primary btn-sm px-4 ms-2">
                            <i class="bi bi-eye"></i> View Cart
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Custom Hover CSS -->
<style>
    .product-card {
        transition: all 0.3s ease-in-out;
        border-radius: 12px;
    }
    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .product-img {
        height: 250px;
        width: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }
    .product-card:hover .product-img {
        transform: scale(1.08);
    }
</style>
@endsection
