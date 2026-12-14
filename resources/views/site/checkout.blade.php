@extends('site.layouts.app')
@section('title', "Cart & Shipping")

@section('content')
<!-- Page Content -->
<!-- Banner Starts Here -->
<div class="banner header-text">
    <div class="owl-banner owl-carousel">
        <div class="banner-item-01">
            <div class="text-content">
                <h4>Checkout & Cart</h4>
            </div>
        </div>
    </div>
</div>
<!-- Banner Ends Here -->

<div class="container my-5">

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">

        <div class="col-lg-6 col-md-6 mb-4">
            <h2>Cart Items</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Title</th>
                        <th scope="col">Price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">SubTotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cartItems as $item)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $item['product']->title }}</td>
                        <td>${{ $item['product']->price }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>${{ $item['product']->price * $item['quantity'] }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Your cart is empty</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if (!empty($cartItems))
            <div class="card p-3 bg-light">
                <h4>Cart Total</h4>
                <p class="fs-5 fw-bold text-success">Total : ${{ $totalPrice }}</p>
            </div>
            @endif
        </div>

        <div class="col-lg-6 col-md-6 mb-4">
            <h2>Shipping Information</h2>
            <div class="card p-3 shadow-sm">
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <label for="customer_name">Customer Name</label>
                        <input type="text" class="form-control" id="customer_name" placeholder="Enter name" name="customer_name" value="{{ old('customer_name', auth()->check() ? auth()->user()->name : '') }}">
                    </div>

                    <div class="form-group mb-3">
                        <label for="customer_phone">Customer Phone</label>
                        <input type="text" class="form-control" id="customer_phone" placeholder="Enter phone number" name="customer_phone" value="{{ old('customer_phone') }}">
                    </div>

                    <div class="form-group mb-3">
                        <label for="address">Shipping Address</label>
                        <textarea class="form-control" id="address" placeholder="Enter shipping address" name="shipping_address" rows="2">{{ old('shipping_address') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Complete Order</button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection