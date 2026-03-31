@extends('layouts.app')

@section('content')
    @include('partials.page-hero', ['title' => 'Order Confirmation', 'subtitle' => 'Your order has been created successfully (no payment required).'])

    <div class="row g-4">
        <div class="col-lg-7">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="border rounded-3 bg-white p-3">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Order ID</div>
                        <div class="fw-semibold">#{{ $order->id }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small">Status</div>
                        <div class="fw-semibold">{{ $order->status }}</div>
                    </div>
                </div>

                <div class="border-top pt-3">
                    <div class="fw-semibold mb-2">Customer</div>
                    <div>{{ $order->customer_name }}</div>
                    <div class="text-muted small">{{ $order->customer_email }}</div>
                    @if ($order->customer_phone)
                        <div class="text-muted small">{{ $order->customer_phone }}</div>
                    @endif
                    <div class="mt-2">{{ $order->customer_address }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="border rounded-3 bg-white p-3">
                <h4 class="fw-bold mb-3">Items</h4>

                @foreach ($order->items as $item)
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="fw-semibold">{{ $item->product_name }}</div>
                            <div class="text-muted small">
                                {{ (int) $item->quantity }} x {{ number_format((float) $item->unit_price, 2) }} USD
                            </div>
                        </div>
                        <div class="fw-semibold">{{ number_format((float) $item->subtotal, 2) }} USD</div>
                    </div>
                @endforeach

                <div class="border-top pt-3 mt-3 d-flex justify-content-between">
                    <div class="fw-semibold">Total</div>
                    <div class="fs-4 fw-bold">
                        {{ number_format((float) $order->total_amount, 2) }} USD
                    </div>
                </div>

                <a href="{{ route('products.index') }}" class="btn btn-dark w-100 mt-3">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
@endsection

