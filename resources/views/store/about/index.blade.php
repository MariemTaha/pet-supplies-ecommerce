@extends('layouts.app')

@section('content')
    @include('partials.page-hero', ['title' => 'About Us', 'subtitle' => 'A full-stack e-commerce simulation using Laravel, Blade, and a dynamic cart.'])

    <div class="bg-white border rounded-3 p-4 mt-2">
        <p class="text-muted">
            Welcome to our E-commerce store. This project is a full-stack simulation built with Laravel,
            featuring a responsive storefront, product browsing, cart management, and checkout flow.
        </p>
        <p class="text-muted mb-0">
            Use it for your final presentation and documentation: it demonstrates real-world development
            skills end-to-end.
        </p>
    </div>
@endsection

