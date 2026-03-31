@extends('layouts.app')

@section('content')
    @include('partials.page-hero', ['title' => 'Shopping Cart', 'subtitle' => 'Edit quantities, remove items, and calculate totals instantly.'])

    <div class="mt-2 mb-3">
        <a class="text-decoration-none" href="{{ route('products.index') }}">Continue shopping</a>
    </div>

    @if (empty($items))
        <div class="alert alert-warning">
            Your cart is empty.
        </div>
    @else
        <form method="POST" action="{{ route('cart.update') }}" id="cart-update-form">
            @csrf
            <div class="table-responsive bg-white border rounded-3">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 90px;">Image</th>
                            <th>Product</th>
                            <th style="width: 140px;">Unit Price</th>
                            <th style="width: 130px;">Qty</th>
                            <th style="width: 150px;">Subtotal</th>
                            <th style="width: 90px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            @php
                                /** @var \App\Models\Product $p */
                                $p = $item['product'];
                                $pid = (int) $p->id;
                            @endphp
                            <tr class="cart-line" data-product-id="{{ $pid }}" data-unit-price="{{ $item['unit_price'] }}">
                                <td>
                                    <img src="{{ $p->image_url }}"
                                        alt="{{ $p->name }}"
                                        style="width: 80px; height: 60px; object-fit: cover;"
                                        class="rounded">
                                </td>
                                <td>
                                    <a class="text-decoration-none fw-semibold" href="{{ route('products.show', $p) }}">{{ $p->name }}</a>
                                </td>
                                <td class="text-muted">
                                    {{ number_format((float) $item['unit_price'], 2) }} USD
                                </td>
                                <td>
                                    <input type="number"
                                        name="quantities[{{ $pid }}]"
                                        value="{{ (int) $item['quantity'] }}"
                                        min="1"
                                        max="99"
                                        class="form-control cart-qty">
                                </td>
                                <td class="fw-semibold">
                                    <span class="line-subtotal">
                                        {{ number_format((float) $item['line_subtotal'], 2) }}
                                    </span>
                                    USD
                                </td>
                                <td class="text-end">
                                    <button
                                        type="submit"
                                        formaction="{{ route('cart.remove') }}"
                                        formmethod="POST"
                                        name="product_id"
                                        value="{{ $pid }}"
                                        class="btn btn-link text-danger cart-remove p-0 text-decoration-none"
                                        data-product-id="{{ $pid }}"
                                        data-remove-url="{{ route('cart.remove') }}">
                                        Remove
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mt-3">
                <div class="text-muted">
                    Items: <span class="fw-semibold" id="cart-items-count">{{ $cartCount }}</span>
                </div>

                <div class="text-end">
                    <div>Total</div>
                    <div class="fs-4 fw-bold">
                        <span id="cart-grand-total">{{ number_format((float) $cartTotal, 2) }}</span> USD
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-end mt-3">
                <button class="btn btn-outline-dark" type="submit">Update Cart</button>
                <a class="btn btn-dark" href="{{ route('checkout.create') }}">Checkout</a>
            </div>
        </form>
    @endif
@endsection

