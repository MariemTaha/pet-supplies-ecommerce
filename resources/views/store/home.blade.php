@extends('layouts.app')

@section('main_container', 'container-fluid p-0')

@section('content')
    <style>
        .home-hero {
            background: #f7f4ee;
            padding: 20px 0 10px;
        }

        .home-rating-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px;
            background: #6f57ff;
            border-radius: 10px;
            color: #fff;
            width: fit-content;
        }

        .home-rating-score {
            font-weight: 800;
            font-size: 18px;
            letter-spacing: 0.2px;
        }

        .home-hero-title {
            font-family: Georgia, "Times New Roman", Times, serif;
            font-weight: 800;
            font-size: clamp(40px, 4.6vw, 66px);
            line-height: 0.95;
            letter-spacing: -0.5px;
        }

        .home-hero-money {
            color: #6f57ff;
            font-family: "Comic Sans MS", "Bradley Hand", cursive;
            font-weight: 800;
            font-style: italic;
            text-decoration: underline;
            text-decoration-color: rgba(111, 87, 255, 0.45);
            text-underline-offset: 10px;
        }

        .home-hero-visual {
            height: 330px;
            overflow: hidden;
            border-radius: 24px;
            display: flex;
            align-items: stretch;
            justify-content: stretch;
        }

        .home-hero-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* show the right side (woman + doodles) */
            object-position: 100% 36%;
        }
    </style>

    <section class="home-hero">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="home-rating-badge mb-4">
                        <span class="home-rating-score">4.8</span>
                        <div style="line-height:1.05;">
                            <div style="font-size:12px; font-weight:600;">Rating on Shopify</div>
                            <div style="font-size:12px; font-weight:600; opacity:0.95;">App Store</div>
                        </div>
                    </div>

                    <h1 class="home-hero-title mb-0">
                        Fulfilled over<br>
                        <span class="home-hero-money">$1000</span> in<br>
                        orders!!!
                    </h1>
                </div>

                <div class="col-lg-5">
                    <div class="home-hero-visual bg-transparent">
                        <img src="{{ asset('images/hero-cat.png') }}" alt="Hero illustration">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="fw-bold m-0">Featured Products</h2>
            <a class="text-decoration-none" href="{{ route('products.index') }}">View all</a>
        </div>

        <div class="row g-3">
            @forelse ($featuredProducts as $product)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100">
                        <img class="card-img-top product-image"
                            src="{{ asset($product->image_url) }}"
                            alt="{{ $product->name }}">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted mb-2">{{ number_format((float) $product->price, 2) }} USD</p>

                            <div class="mt-auto d-flex gap-2">
                                <form method="POST" action="{{ route('cart.add') }}" class="w-100">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-dark w-100">
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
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
    </section>
@endsection

