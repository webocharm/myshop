@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="text-center fw-bold text-primary mb-4">🧾 Checkout</h2>

    @php
        $cart = session('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
    @endphp

    @if(count($cart) > 0)
    <div class="row">
        <!-- 🧍‍♂️ Customer Info -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="fw-bold text-secondary mb-3">Billing Details</h5>
                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input type="text" name="phone" class="form-control" placeholder="03XXXXXXXXX" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">City</label>
                                <input type="text" name="city" class="form-control" placeholder="Enter your city" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Shipping Address</label>
                            <textarea name="address" rows="3" class="form-control" placeholder="Enter complete address" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 💰 Order Summary -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold text-secondary text-center mb-3">Order Summary</h5>

                    <ul class="list-group mb-3">
                        @foreach($cart as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $item['name'] }} (x{{ $item['quantity'] }})
                                <span>Rs. {{ number_format($item['price'] * $item['quantity']) }}</span>
                            </li>
                        @endforeach
                        <li class="list-group-item d-flex justify-content-between fw-bold">
                            Total
                            <span id="checkout-total">Rs. {{ number_format($total) }}</span>
                        </li>
                    </ul>

                    <div class="alert alert-info small">
                        <strong>Note:</strong> Total amount is auto-synced with your cart.
                    </div>
                </div>
            </div>
        </div>
    </div>

    @else
    <div class="alert alert-warning text-center">
        <h5>Your cart is empty!</h5>
        <a href="{{ route('products') }}" class="btn btn-primary mt-3">Continue Shopping</a>
    </div>
    @endif
</div>

<style>
.card {
    border-radius: 14px;
}
.btn-success {
    background: linear-gradient(to right, #198754, #20c997);
    border: none;
}
.btn-success:hover {
    background: linear-gradient(to right, #157347, #17a589);
}
</style>
@endsection
