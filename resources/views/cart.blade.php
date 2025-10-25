@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="text-center fw-bold text-primary mb-4">🛒 Your Shopping Cart</h2>

    @if(session('cart') && count(session('cart')) > 0)
        <div class="row">
            <!-- Cart Table -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <table class="table align-middle text-center">
                            <thead class="table-primary">
                                <tr>
                                    <th>Image</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach(session('cart') as $id => $details)
                                    @php 
                                        $itemTotal = $details['price'] * $details['quantity']; 
                                        $total += $itemTotal;
                                    @endphp
                                    <tr data-id="{{ $id }}">
                                        <td>
                                            <img src="{{ asset('images/products/' . $details['image']) }}" 
                                                 alt="{{ $details['name'] }}" 
                                                 width="80" class="rounded shadow-sm">
                                        </td>
                                        <td class="fw-semibold">{{ $details['name'] }}</td>
                                        <td>Rs. {{ number_format($details['price']) }}</td>
                                        <td style="width:130px;">
                                            <input type="number" 
                                                class="form-control quantity-input text-center" 
                                                value="{{ $details['quantity'] }}" 
                                                min="1"
                                                style="border-radius:8px; border:1px solid #ccc; box-shadow:none; color:#333;">
                                        </td>
                                        <td class="item-total">Rs. {{ number_format($itemTotal) }}</td>
                                        <td>
                                            <form action="{{ route('cart.remove', $id) }}" method="POST" onsubmit="return confirm('Remove this item?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="fw-bold text-secondary text-center mb-3">Order Summary</h5>
                        <ul class="list-group mb-3" id="order-summary">
                            @foreach(session('cart') as $id => $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center" data-id="{{ $id }}">
                                    <span>{{ $item['name'] }} × <strong class="summary-qty">{{ $item['quantity'] }}</strong></span>
                                    <span class="summary-total">Rs. {{ number_format($item['price'] * $item['quantity']) }}</span>
                                </li>
                            @endforeach
                            <li class="list-group-item d-flex justify-content-between fw-bold">
                                Total
                                <span id="cart-total">Rs. {{ number_format($total) }}</span>
                            </li>
                        </ul>
                        <a href="{{ route('checkout') }}" target="_blank" class="btn btn-success btn-lg w-100">
                            Proceed to Checkout →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-warning text-center">
            <h4>Your cart is empty!</h4>
            <a href="{{ route('products') }}" class="btn btn-primary mt-3">Continue Shopping</a>
        </div>
    @endif
</div>

<!-- 🔁 AJAX Script for Updating Quantity -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const inputs = document.querySelectorAll(".quantity-input");

    inputs.forEach(input => {
        input.addEventListener("change", function() {
            const tr = input.closest("tr");
            const id = tr.getAttribute("data-id");
            const quantity = input.value;

            fetch(`{{ url('cart/update-quantity') }}/${id}`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ quantity: quantity })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update table total
                    tr.querySelector(".item-total").textContent = "Rs. " + data.itemTotal;
                    document.getElementById("cart-total").textContent = "Rs. " + data.newTotal;

                    // Update summary total
                    const summaryItem = document.querySelector(`#order-summary li[data-id='${id}']`);
                    if (summaryItem) {
                        summaryItem.querySelector(".summary-qty").textContent = quantity;
                        summaryItem.querySelector(".summary-total").textContent = "Rs. " + data.itemTotal;
                    }
                }
            })
            .catch(err => console.error(err));
        });
    });
});
</script>
@endsection
