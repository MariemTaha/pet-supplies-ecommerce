@extends('layouts.app')

@section('content')
    @include('partials.page-hero', ['title' => 'Contact Us', 'subtitle' => 'Send us your message. We store it in the database.'])

    <div class="row g-4">
        <div class="col-lg-6">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="5" required>{{ old('message') }}</textarea>
                </div>

                <button class="btn btn-dark w-100" type="submit">Send Message</button>
            </form>
        </div>

        <div class="col-lg-6">
            <div class="border rounded-3 bg-white p-4">
                <h4 class="fw-bold mb-2">Customer Support</h4>
                <p class="text-muted mb-3">
                    We respond within 24 hours. This demo stores your messages in the database (no email is sent).
                </p>
                <div class="small text-muted">
                    Email: support@example.com
                    <br>
                    Working hours: 10:00 AM - 6:00 PM
                </div>
            </div>
        </div>
    </div>
@endsection

