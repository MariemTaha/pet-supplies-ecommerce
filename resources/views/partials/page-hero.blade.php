<section class="page-hero" style="background:#f7f4ee;">
    <div class="container py-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <h1 class="fw-bold mb-1" style="font-family: Georgia, 'Times New Roman', Times, serif; font-size: clamp(28px, 3vw, 40px); line-height:1.1;">
                    {{ $title }}
                </h1>
                @if (isset($subtitle) && $subtitle)
                    <p class="text-muted mb-0">{{ $subtitle }}</p>
                @endif
            </div>
            <div class="col-lg-5">
                <div style="height:160px; overflow:hidden; border-radius:22px; background:#fff;">
                    <img src="{{ asset('images/hero-cat.png') }}" alt="Hero image" style="width:100%; height:100%; object-fit:cover; object-position:50% 20%;">
                </div>
            </div>
        </div>
    </div>
</section>

