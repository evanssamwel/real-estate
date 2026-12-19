<section class="ev-hero-wrap">
    <div class="carousel carousel-slider center ev-hero-carousel">
        @if($sliders && count($sliders) > 0)
            @foreach($sliders as $slider)
                @php
                    $sliderBg = (Storage::disk('public')->exists('slider/'.$slider->image) && $slider->image)
                        ? Storage::url('slider/'.$slider->image)
                        : asset('frontend/images/real_estate.jpg');
                @endphp
                <div class="carousel-item ev-hero-slide" style="background-image: url('{{ $sliderBg }}');" href="#slide-{{ $slider->id }}!">
                    <div class="ev-hero-overlay"></div>
                    <div class="ev-hero-content container">
                        <span class="ev-hero-kicker">Curated Architectural Residences</span>
                        <h1 class="ev-hero-title">{{ $slider->title }}</h1>
                        <p class="ev-hero-subtitle">{{ $slider->description }}</p>
                        <div class="ev-hero-actions">
                            <a href="{{ route('property') }}" class="btn-large ev-btn-gold waves-effect waves-light">
                                Explore Properties
                                <i class="material-icons right">arrow_forward</i>
                            </a>
                            <a href="{{ route('agents') }}" class="btn-large ev-btn-outline waves-effect waves-light">
                                Meet Our Advisors
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="carousel-item ev-hero-slide" style="background-image: url('{{ asset('frontend/images/real_estate.jpg') }}');" href="#slide-default!">
                <div class="ev-hero-overlay"></div>
                <div class="ev-hero-content container">
                    <span class="ev-hero-kicker">Curated Architectural Residences</span>
                    <h1 class="ev-hero-title">Find a Place You'll Love to Call Home</h1>
                    <p class="ev-hero-subtitle">Discover handpicked modern villas, city penthouses, and serene coastal retreats.</p>
                    <div class="ev-hero-actions">
                        <a href="{{ route('property') }}" class="btn-large ev-btn-gold waves-effect waves-light">
                            Explore Properties
                            <i class="material-icons right">arrow_forward</i>
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if($sliders && count($sliders) > 1)
        <button type="button" class="ev-hero-arrow hero-nav-prev" aria-label="Previous slide">
            <i class="material-icons">chevron_left</i>
        </button>
        <button type="button" class="ev-hero-arrow hero-nav-next" aria-label="Next slide">
            <i class="material-icons">chevron_right</i>
        </button>
    @endif
</section>
