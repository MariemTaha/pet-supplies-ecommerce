@extends('layouts.app')

@section('content')
    @include('partials.page-hero', ['title' => 'Products', 'subtitle' => 'Browse all products and add them to your cart.'])

    <div class="row g-3 align-items-center mb-3 mt-2">
        <div class="col-md-12">
            <form class="d-flex gap-2" method="GET" action="{{ route('products.index') }}">
                <input type="text" name="search" class="form-control" placeholder="Search products..."
                    value="{{ $search }}">
                <button class="btn btn-dark" type="submit">Search</button>
            </form>
        </div>
    </div>

    <div class="row g-3">
        @forelse ($products as $product)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card product-card h-100">
                    <img class="card-img-top product-image" src="{{ asset($product->image_url) }}"
                        alt="{{ $product->name }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted mb-2">{{ number_format((float) $product->price, 2) }} USD</p>

                        <form method="POST" action="{{ route('cart.add') }}" class="mt-auto">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit"
                                class="btn btn-dark"
                                data-add-to-cart
                                data-add-to-cart-url="{{ route('cart.add') }}"
                                data-product-id="{{ $product->id }}"
                                data-product-qty="1"
                                data-redirect="/cart">
                                Add to Cart
                            </button>
                        </form>

                        <a class="btn btn-outline-dark mt-2" href="{{ route('products.show', $product) }}">Details</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">No products found.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endsection

