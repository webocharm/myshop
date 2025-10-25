@extends('layouts.app')

@section('content')
<div class="container my-5 text-center">
    <div class="card shadow-sm border-0 p-5">
        <h2 class="text-success fw-bold mb-3">🎉 Order Placed Successfully!</h2>
        <p class="text-muted mb-4">
            Thank you for your purchase. Your order has been successfully processed.
        </p>
        <a href="{{ route('products') }}" class="btn btn-primary btn-lg">Continue Shopping</a>
    </div>
</div>
@endsection
