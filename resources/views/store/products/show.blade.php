@extends('layouts.app')

@section('content')
    @include('partials.page-hero', ['title' => 'Product Details', 'subtitle' => 'View price, description, and add to your cart.'])

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="border rounded-3 bg-white p-2">
                <img src="{{ asset($product->image_url) }}" class="w-100 rounded-3 product-image" alt="{{ $product->name }}">
            </div>
        </div>
        <div class="col-lg-6">
            <h2 class="fw-bold mb-2">{{ $product->name }}</h2>
            <div class="fs-4 fw-semibold mb-3">{{ number_format((float) $product->price, 2) }} USD</div>
            <p class="text-muted mb-4">{{ $product->description }}</p>

            <form method="POST" action="{{ route('cart.add') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <div class="input-group w-250" style="max-width: 160px;">
                        <span class="input-group-text">Qty</span>
                        <input id="qty-{{ $product->id }}" name="quantity" type="number" min="1" max="99" value="1"
                            class="form-control" />
                    </div>

                    <button type="submit"
                        class="btn btn-dark"
                        data-add-to-cart
                        data-add-to-cart-url="{{ route('cart.add') }}"
                        data-product-id="{{ $product->id }}"
                        data-qty-selector="#qty-{{ $product->id }}"
                        data-redirect="/cart">
                        Add to Cart
                    </button>
                </div>
            </form>

            <a class="btn btn-outline-dark" href="{{ route('products.index') }}">Back to Products</a>
        </div>
    </div>
@endsection

