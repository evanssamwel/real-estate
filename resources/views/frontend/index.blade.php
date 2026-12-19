@extends('frontend.layouts.app')

@section('content')

    <!-- TRUST STATS BAR -->
    @if(isset($stats))
    <section class="ev-stats-strip">
        <div class="container">
            <div class="ev-stats-grid">
                <div class="ev-stat-item">
                    <strong>{{ $stats['properties'] }}+</strong>
                    <span>Curated Residences</span>
                </div>
                <div class="ev-stat-item">
                    <strong>{{ $stats['cities'] }}</strong>
                    <span>Prime Destinations</span>
                </div>
                <div class="ev-stat-item">
                    <strong>{{ $stats['advisors'] }}+</strong>
                    <span>Verified Advisors</span>
                </div>
                <div class="ev-stat-item">
                    <strong>4.9 / 5</strong>
                    <span>Client Satisfaction</span>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- FEATURED PROPERTIES SECTION -->
    <section class="ev-section ev-bg-white">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Handpicked Portfolio</span>
                <h2 class="ev-heading">Featured Residences</h2>
                <p class="ev-subheading">Explore architectural homes and luxury apartments curated for light, craft, and location.</p>
            </div>

            <div class="row ev-grid-row">
                @foreach($properties as $property)
                    @php
                        $propImg = (Storage::disk('public')->exists('property/'.$property->image) && $property->image)
                            ? Storage::url('property/'.$property->image)
                            : asset('frontend/images/real_estate.jpg');
                        $isSaved = isset($savedPropertyIds) && in_array($property->id, $savedPropertyIds);
                        $isComparing = isset($comparePropertyIds) && in_array($property->id, $comparePropertyIds);
                        $ppsqft = $property->area > 0 ? round($property->price / $property->area, $property->purpose == 'rent' ? 2 : 0) : null;
                    @endphp
                    <div class="col s12 m6 l4 ev-grid-col">
                        <article class="card ev-prop-card">
                            <div class="card-image ev-prop-media">
                                <a href="{{ route('property.show', $property->slug) }}">
                                    <img src="{{ $propImg }}" alt="{{ $property->title }}" loading="lazy">
                                </a>
                                <span class="ev-badge ev-badge-{{ $property->purpose }}">
                                    For {{ ucfirst($property->purpose) }}
                                </span>
                                <div class="ev-card-float-actions">
                                    <button type="button"
                                            class="ev-compare-btn {{ $isComparing ? 'is-comparing' : '' }}"
                                            data-id="{{ $property->id }}"
                                            title="{{ $isComparing ? 'Remove from Compare' : 'Compare Residence' }}"
                                            aria-label="Toggle compare">
                                        <i class="material-icons">compare_arrows</i>
                                    </button>
                                    <button type="button"
                                            class="ev-fav-btn {{ $isSaved ? 'is-saved' : '' }}"
                                            data-id="{{ $property->id }}"
                                            title="{{ $isSaved ? 'Remove from Saved Homes' : 'Save to Wishlist' }}"
                                            aria-label="Toggle favorite">
                                        <i class="material-icons">{{ $isSaved ? 'favorite' : 'favorite_border' }}</i>
                                    </button>
                                </div>
                                <div class="ev-price-tag">
                                    &dollar;{{ number_format($property->price) }}@if($property->purpose == 'rent')<small>/mo</small>@endif
                                    @if($ppsqft && $property->purpose == 'sale')
                                        <span class="ev-ppsqft-chip">&dollar;{{ number_format($ppsqft) }}/sqft</span>
                                    @endif
                                </div>
                            </div>

                            <div class="card-content ev-prop-body">
                                <div class="ev-prop-meta-top">
                                    <span class="ev-prop-type">{{ ucfirst($property->type) }} &middot; {{ ucfirst($property->city) }}</span>
                                    <div class="ev-rating-wrap" id="propertyrating-{{ $property->id }}"></div>
                                </div>

                                <h3 class="ev-prop-title">
                                    <a href="{{ route('property.show', $property->slug) }}" title="{{ $property->title }}">
                                        {{ str_limit($property->title, 42) }}
                                    </a>
                                </h3>

                                <div class="ev-prop-location">
                                    <i class="material-icons">place</i>
                                    <span>{{ $property->address }}</span>
                                </div>
                            </div>

                            <div class="card-action ev-prop-specs">
                                <span title="Bedrooms">
                                    <i class="material-icons">hotel</i>
                                    <strong>{{ $property->bedroom }}</strong> Beds
                                </span>
                                <span title="Bathrooms">
                                    <i class="material-icons">hot_tub</i>
                                    <strong>{{ $property->bathroom }}</strong> Baths
                                </span>
                                <span title="Floor Area">
                                    <i class="material-icons">straighten</i>
                                    <strong>{{ number_format($property->area) }}</strong> sqft
                                </span>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="center m-t-30 ev-hero-actions">
                <a href="{{ route('property') }}" class="btn-large ev-btn-navy waves-effect waves-light">
                    View All Properties
                    <i class="material-icons right">arrow_forward</i>
                </a>
                <a href="{{ route('map') }}" class="btn-large ev-btn-gold waves-effect waves-light">
                    Explore Interactive Map
                    <i class="material-icons right">map</i>
                </a>
            </div>
        </div>
    </section>

    <!-- EXPLORE BY CITY SHOWCASE -->
    @if(isset($cityShowcase) && count($cityShowcase) > 0)
    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Prime Neighborhoods</span>
                <h2 class="ev-heading">Explore by Destination</h2>
                <p class="ev-subheading">Browse curated homes in our most sought-after coastal and urban markets.</p>
            </div>

            <div class="row ev-grid-row">
                @foreach($cityShowcase as $cityCard)
                    @php
                        $cImg = (Storage::disk('public')->exists('property/'.$cityCard['image']) && $cityCard['image'])
                            ? Storage::url('property/'.$cityCard['image'])
                            : asset('frontend/images/real_estate.jpg');
                    @endphp
                    <div class="col s12 m6 l3 ev-grid-col">
                        <a href="{{ route('property.city', $cityCard['city_slug']) }}" class="ev-city-card">
                            <img src="{{ $cImg }}" alt="{{ $cityCard['city'] }}" loading="lazy">
                            <div class="ev-city-card-overlay"></div>
                            <div class="ev-city-card-body">
                                <h3>{{ $cityCard['city'] }}</h3>
                                <span>{{ $cityCard['count'] }} {{ $cityCard['count'] == 1 ? 'Residence' : 'Residences' }} &rarr;</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- SERVICE SECTION -->
    <section class="ev-section ev-bg-white">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Full-Service Brokerage</span>
                <h2 class="ev-heading">How We Help You Move</h2>
                <p class="ev-subheading">Thoughtful guidance from private search through closing day.</p>
            </div>

            <div class="row ev-grid-row">
                @foreach($services as $service)
                    <div class="col s12 m4 ev-grid-col">
                        <div class="ev-service-card">
                            <div class="ev-service-icon">
                                <i class="material-icons">{{ $service->icon }}</i>
                            </div>
                            <h3>{{ $service->title }}</h3>
                            <p>{{ $service->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS SECTION -->
    <section class="ev-section ev-bg-navy">
        <div class="container">
            <div class="ev-section-header ev-header-light">
                <span class="ev-eyebrow">Client Stories</span>
                <h2 class="ev-heading">Trusted by Homeowners</h2>
                <p class="ev-subheading">What buyers, sellers, and relocating families say about working with our advisors.</p>
            </div>

            <div class="row ev-grid-row">
                @foreach($testimonials as $testimonial)
                    @php
                        $testImg = (Storage::disk('public')->exists('testimonial/'.$testimonial->image) && $testimonial->image)
                            ? Storage::url('testimonial/'.$testimonial->image)
                            : asset('frontend/images/default.png');
                    @endphp
                    <div class="col s12 m4 ev-grid-col">
                        <div class="ev-testimonial-card">
                            <div class="ev-stars" aria-label="5 out of 5 stars">
                                <i class="material-icons">star</i>
                                <i class="material-icons">star</i>
                                <i class="material-icons">star</i>
                                <i class="material-icons">star</i>
                                <i class="material-icons">star</i>
                            </div>
                            <p class="ev-quote">&ldquo;{{ $testimonial->testimonial }}&rdquo;</p>
                            <div class="ev-testimonial-author">
                                <img src="{{ $testImg }}" alt="{{ $testimonial->name }}">
                                <div>
                                    <strong>{{ $testimonial->name }}</strong>
                                    <span>Verified Client</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- BLOG SECTION -->
    <section class="ev-section ev-bg-white">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Editorial Journal</span>
                <h2 class="ev-heading">Architecture &amp; Market Insights</h2>
                <p class="ev-subheading">Design inspiration, interior craft, and guidance for buyers and homeowners.</p>
            </div>

            <div class="row ev-grid-row">
                @foreach($posts as $post)
                    @php
                        $postImg = (Storage::disk('public')->exists('posts/'.$post->image) && $post->image)
                            ? Storage::url('posts/'.$post->image)
                            : asset('frontend/images/real_estate.jpg');
                    @endphp
                    <div class="col s12 m4 ev-grid-col">
                        <article class="card ev-blog-card">
                            <div class="card-image ev-blog-media">
                                <a href="{{ route('blog.show', $post->slug) }}">
                                    <img src="{{ $postImg }}" alt="{{ $post->title }}" loading="lazy">
                                </a>
                                @if($post->categories->first())
                                    <span class="ev-blog-cat">{{ $post->categories->first()->name }}</span>
                                @endif
                            </div>

                            <div class="card-content ev-blog-body">
                                <div class="ev-blog-meta">
                                    <span><i class="material-icons">person</i> {{ $post->user->name }}</span>
                                    <span><i class="material-icons">schedule</i> {{ $post->created_at->diffForHumans() }}</span>
                                </div>
                                <h3 class="ev-blog-title">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="ev-blog-excerpt">{{ str_limit(strip_tags($post->body), 125) }}</p>
                                <a href="{{ route('blog.show', $post->slug) }}" class="ev-read-more">
                                    Read Article <i class="material-icons">arrow_forward</i>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection

@section('scripts')
<script>
    $(function(){
        var js_properties = <?php echo json_encode($properties); ?>;
        js_properties.forEach(function(element) {
            if(element.rating){
                var elmt = element.rating;
                var sum = 0;
                for(var i = 0; i < elmt.length; i++){
                    sum += parseFloat(elmt[i].rating);
                }
                var avg = elmt.length ? (sum / elmt.length) : 0;
                $("#propertyrating-" + element.id).rateYo({
                    rating: isNaN(avg) ? 0 : avg,
                    starWidth: "15px",
                    ratedFill: "#C89B54",
                    normalFill: "#E2E8F0",
                    readOnly: true
                });
            }
        });
    });
</script>
@endsection
