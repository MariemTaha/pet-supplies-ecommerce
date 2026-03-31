@extends('layouts.app')

@section('content')
    @include('partials.page-hero', ['title' => 'Checkout', 'subtitle' => 'Fill the details and place your order (no real payment required).'])

    <div class="row g-4">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="customer_name" class="form-control" required
                        value="{{ old('customer_name') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="customer_email" class="form-control" required
                        value="{{ old('customer_email') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone (optional)</label>
                    <input type="text" name="customer_phone" class="form-control"
                        value="{{ old('customer_phone') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="customer_address" class="form-control" rows="4" required>{{ old('customer_address') }}</textarea>
                </div>

                <button class="btn btn-dark w-100" type="submit">
                    Place Order
                </button>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="border rounded-3 bg-white p-3">
                <h4 class="fw-bold mb-3">Order Summary</h4>

                @foreach ($items as $item)
                    @php $p = $item['product']; @endphp
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="fw-semibold">{{ $p->name }}</div>
                            <div class="text-muted small">
                                {{ (int) $item['quantity'] }} x {{ number_format((float) $item['unit_price'], 2) }} USD
                            </div>
                        </div>
                        <div class="fw-semibold">
                            {{ number_format((float) $item['line_subtotal'], 2) }} USD
                        </div>
                    </div>
                @endforeach

                <div class="border-top pt-3 mt-3 d-flex justify-content-between">
                    <div class="fw-semibold">Total</div>
                    <div class="fs-4 fw-bold">
                        <span>{{ number_format((float) $cartTotal, 2) }}</span> USD
                    </div>
                </div>

                <a class="btn btn-outline-dark w-100 mt-3" href="{{ route('cart.index') }}">Back to Cart</a>
            </div>
        </div>
    </div>
@endsection

