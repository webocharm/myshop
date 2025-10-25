@extends('layouts.master')

@section('title', 'Products')

@section('content')
<div class="container">
    <h2 class="text-center mb-4">Our Featured Products</h2>

    <div class="row">
        @foreach ([
            ['name' => 'Smart Watch', 'price' => '$120', 'image' => 'smartwatch.jpg'],
            ['name' => 'Wireless Earbuds', 'price' => '$80', 'image' => 'earbuds.jpg'],
            ['name' => 'Bluetooth Speaker', 'price' => '$60', 'image' => 'speaker.jpg'],
            ['name' => 'Gaming Mouse', 'price' => '$40', 'image' => 'mouse.jpg'],
            ['name' => 'Mechanical Keyboard', 'price' => '$90', 'image' => 'keyboard.jpg'],
            ['name' => 'Laptop Stand', 'price' => '$45', 'image' => 'laptopstand.jpg'],
            ['name' => 'Smartphone Tripod', 'price' => '$35', 'image' => 'tripod.jpg'],
            ['name' => 'USB-C Hub', 'price' => '$25', 'image' => 'hub.jpg'],
        ] as $product)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/products/' . $product['image']) }}" class="card-img-top" alt="{{ $product['name'] }}" style="height: 200px; object-fit: cover;">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $product['name'] }}</h5>
                    <p class="text-muted">{{ $product['price'] }}</p>
                    <a href="#" class="btn btn-primary">Add to Cart</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
