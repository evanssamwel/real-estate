@extends('frontend.layouts.app')

@section('content')

    <section class="ev-section ev-bg-soft">
        <div class="container">

            <div class="ev-section-header">
                <span class="ev-eyebrow">Curated Listings</span>
                <h2 class="ev-heading">Explore Properties</h2>
                <p class="ev-subheading">Filter by city, type, or purpose—and sort to find your ideal residence.</p>
            </div>

            <div class="ev-city-pills">
                <a href="{{ route('property', request()->except('page')) }}" class="ev-city-pill {{ Request::is('property') ? 'active' : '' }}">All Cities</a>
                @foreach($cities as $city)
                    <a href="{{ route('property.city', array_merge(['cityslug' => $city->city_slug], request()->except('page'))) }}" class="ev-city-pill {{ Request::is('property/city/'.$city->city_slug) ? 'active' : '' }}">
                        <i class="material-icons">place</i> {{ $city->city }}
                    </a>
                @endforeach
            </div>

            <div class="ev-toolbar">
                <div class="ev-toolbar-pills">
                    <a href="{{ request()->fullUrlWithQuery(['purpose' => null, 'type' => null, 'featured' => null, 'page' => null]) }}"
                       class="ev-chip {{ !request('purpose') && !request('type') && !request('featured') ? 'active' : '' }}">All ({{ $properties->total() }})</a>
                    <a href="{{ request()->fullUrlWithQuery(['purpose' => 'sale', 'page' => null]) }}"
                       class="ev-chip {{ request('purpose') == 'sale' ? 'active' : '' }}">For Sale</a>
                    <a href="{{ request()->fullUrlWithQuery(['purpose' => 'rent', 'page' => null]) }}"
                       class="ev-chip {{ request('purpose') == 'rent' ? 'active' : '' }}">For Rent</a>
                    <a href="{{ request()->fullUrlWithQuery(['type' => request('type') == 'house' ? null : 'house', 'page' => null]) }}"
                       class="ev-chip {{ request('type') == 'house' ? 'active' : '' }}">Houses &amp; Villas</a>
                    <a href="{{ request()->fullUrlWithQuery(['type' => request('type') == 'apartment' ? null : 'apartment', 'page' => null]) }}"
                       class="ev-chip {{ request('type') == 'apartment' ? 'active' : '' }}">Apartments</a>
                    <a href="{{ request()->fullUrlWithQuery(['featured' => request('featured') ? null : 1, 'page' => null]) }}"
                       class="ev-chip {{ request('featured') ? 'active' : '' }}"><i class="material-icons">star</i> Featured</a>
                </div>

                <div class="ev-toolbar-right">
                    <form method="GET" action="{{ url()->current() }}" class="ev-sort-form">
                        @foreach(request()->except(['sort', 'page']) as $k => $v)
                            @if(!is_array($v) && $v !== null && $v !== '')
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endif
                        @endforeach
                        <label for="ev-sort-select" class="ev-sort-label">Sort:</label>
                        <select id="ev-sort-select" name="sort" class="browser-default ev-select ev-sort-select" onchange="this.form.submit()">
                            <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Newest First</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="area_desc" {{ request('sort') == 'area_desc' ? 'selected' : '' }}>Largest Area</option>
                            <option value="beds_desc" {{ request('sort') == 'beds_desc' ? 'selected' : '' }}>Most Bedrooms</option>
                        </select>
                    </form>
                    <a href="{{ route('map') }}" class="btn ev-btn-navy ev-map-jump-btn">
                        <i class="material-icons left">map</i> Map View
                    </a>
                </div>
            </div>

            <div class="row ev-grid-row">
                @forelse($properties as $property)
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
                                <span><i class="material-icons">hotel</i> <strong>{{ $property->bedroom }}</strong> Beds</span>
                                <span><i class="material-icons">hot_tub</i> <strong>{{ $property->bathroom }}</strong> Baths</span>
                                <span><i class="material-icons">straighten</i> <strong>{{ number_format($property->area) }}</strong> sqft</span>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col s12">
                        <div class="ev-detail-card center p-30">
                            <i class="material-icons large grey-text">home_work</i>
                            <h5>No properties match these filters</h5>
                            <p class="grey-text">Try clearing one of your active filters to explore more homes.</p>
                            <a href="{{ route('property') }}" class="btn ev-btn-gold m-t-15">Reset Filters</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="m-t-30 m-b-30 center">
                {{ $properties->links() }}
            </div>

        </div>
    </section>

@endsection

@section('scripts')
<script>
    $(function(){
        var js_properties = <?php echo json_encode($properties); ?>;
        if (js_properties && js_properties.data) {
            js_properties.data.forEach(function(element) {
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
        }
    });
</script>
@endsection
