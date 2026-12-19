@extends('frontend.layouts.app')

@section('content')

    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="row">
                <div class="col s12 m4">
                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head">
                            <h5>Refine Search</h5>
                        </div>
                        <div class="ev-detail-card-body">
                            <form class="ev-sidebar-form" action="{{ route('search') }}" method="GET">
                                <div class="m-b-10">
                                    <label class="ev-form-label">City</label>
                                    <input type="text" name="city" id="autocomplete-input-sidebar" class="autocomplete ev-input ev-input-noicon" placeholder="e.g. Miami, New York" value="{{ request('city') }}" autocomplete="off">
                                </div>

                                <div class="m-b-10">
                                    <label class="ev-form-label">Property Type</label>
                                    <select name="type" class="browser-default ev-select">
                                        <option value="">Any Type</option>
                                        <option value="house" {{ request('type') == 'house' ? 'selected' : '' }}>House / Villa</option>
                                        <option value="apartment" {{ request('type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                                    </select>
                                </div>

                                <div class="m-b-10">
                                    <label class="ev-form-label">Purpose</label>
                                    <select name="purpose" class="browser-default ev-select">
                                        <option value="">Buy or Rent</option>
                                        <option value="sale" {{ request('purpose') == 'sale' ? 'selected' : '' }}>For Sale</option>
                                        <option value="rent" {{ request('purpose') == 'rent' ? 'selected' : '' }}>For Rent</option>
                                    </select>
                                </div>

                                <div class="row m-b-0">
                                    <div class="col s6 p-l-0">
                                        <label class="ev-form-label">Bedrooms</label>
                                        <select name="bedroom" class="browser-default ev-select">
                                            <option value="">Any</option>
                                            @foreach($bedroomdistinct as $bedroom)
                                                <option value="{{ $bedroom->bedroom }}" {{ request('bedroom') == $bedroom->bedroom ? 'selected' : '' }}>{{ $bedroom->bedroom }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col s6 p-r-0">
                                        <label class="ev-form-label">Bathrooms</label>
                                        <select name="bathroom" class="browser-default ev-select">
                                            <option value="">Any</option>
                                            @foreach($bathroomdistinct as $bathroom)
                                                <option value="{{ $bathroom->bathroom }}" {{ request('bathroom') == $bathroom->bathroom ? 'selected' : '' }}>{{ $bathroom->bathroom }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row m-b-0 m-t-10">
                                    <div class="col s6 p-l-0">
                                        <label class="ev-form-label">Min Price</label>
                                        <input type="number" name="minprice" class="ev-input ev-input-noicon" placeholder="$0" value="{{ request('minprice') }}">
                                    </div>
                                    <div class="col s6 p-r-0">
                                        <label class="ev-form-label">Max Price</label>
                                        <input type="number" name="maxprice" class="ev-input ev-input-noicon" placeholder="Any" value="{{ request('maxprice') }}">
                                    </div>
                                </div>

                                <div class="row m-b-0 m-t-10">
                                    <div class="col s6 p-l-0">
                                        <label class="ev-form-label">Min Sq Ft</label>
                                        <input type="number" name="minarea" class="ev-input ev-input-noicon" placeholder="0" value="{{ request('minarea') }}">
                                    </div>
                                    <div class="col s6 p-r-0">
                                        <label class="ev-form-label">Max Sq Ft</label>
                                        <input type="number" name="maxarea" class="ev-input ev-input-noicon" placeholder="Any" value="{{ request('maxarea') }}">
                                    </div>
                                </div>

                                <div class="m-t-15 m-b-15">
                                    <div class="switch">
                                        <label>
                                            <input type="checkbox" name="featured" {{ request('featured') ? 'checked' : '' }}>
                                            <span class="lever"></span>
                                            Featured Only
                                        </label>
                                    </div>
                                </div>

                                <button class="btn ev-btn-navy waves-effect waves-light w100" type="submit">
                                    <i class="material-icons left">search</i>
                                    Apply Filters
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col s12 m8">
                    <div class="ev-search-results-bar">
                        <div>
                            <h4>Search Results</h4>
                            <span>{{ $properties->total() }} {{ $properties->total() == 1 ? 'residence' : 'residences' }} found</span>
                        </div>
                        <form method="GET" action="{{ route('search') }}" class="ev-sort-form">
                            @foreach(request()->except(['sort', 'page']) as $k => $v)
                                @if(!is_array($v) && $v !== null && $v !== '')
                                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                                @endif
                            @endforeach
                            <label for="ev-search-sort" class="ev-sort-label">Sort:</label>
                            <select id="ev-search-sort" name="sort" class="browser-default ev-select ev-sort-select" onchange="this.form.submit()">
                                <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="area_desc" {{ request('sort') == 'area_desc' ? 'selected' : '' }}>Largest Area</option>
                                <option value="beds_desc" {{ request('sort') == 'beds_desc' ? 'selected' : '' }}>Most Bedrooms</option>
                            </select>
                        </form>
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
                            <div class="col s12 m6 ev-grid-col">
                                <article class="card ev-prop-card">
                                    <div class="card-image ev-prop-media">
                                        <a href="{{ route('property.show', $property->slug) }}">
                                            <img src="{{ $propImg }}" alt="{{ $property->title }}" loading="lazy">
                                        </a>
                                        <span class="ev-badge ev-badge-{{ $property->purpose }}">For {{ ucfirst($property->purpose) }}</span>
                                        <div class="ev-card-float-actions">
                                            <button type="button"
                                                    class="ev-compare-btn {{ $isComparing ? 'is-comparing' : '' }}"
                                                    data-id="{{ $property->id }}"
                                                    title="{{ $isComparing ? 'Remove from Compare' : 'Compare Residence' }}">
                                                <i class="material-icons">compare_arrows</i>
                                            </button>
                                            <button type="button"
                                                    class="ev-fav-btn {{ $isSaved ? 'is-saved' : '' }}"
                                                    data-id="{{ $property->id }}"
                                                    title="{{ $isSaved ? 'Remove from Saved Homes' : 'Save to Wishlist' }}">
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
                                        <span class="ev-prop-type">{{ ucfirst($property->type) }} &middot; {{ ucfirst($property->city) }}</span>
                                        <h3 class="ev-prop-title">
                                            <a href="{{ route('property.show', $property->slug) }}">{{ str_limit($property->title, 40) }}</a>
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
                                    <i class="material-icons large grey-text">search_off</i>
                                    <h5>No matching residences found</h5>
                                    <p class="grey-text">Try adjusting your price range, bedroom count, or clearing the city filter.</p>
                                    <a href="{{ route('property') }}" class="btn ev-btn-gold m-t-15">View All Properties</a>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="m-t-25 m-b-30 center">
                        {{
                            $properties->appends([
                                'city'      => Request::get('city'),
                                'type'      => Request::get('type'),
                                'purpose'   => Request::get('purpose'),
                                'bedroom'   => Request::get('bedroom'),
                                'bathroom'  => Request::get('bathroom'),
                                'minprice'  => Request::get('minprice'),
                                'maxprice'  => Request::get('maxprice'),
                                'minarea'   => Request::get('minarea'),
                                'maxarea'   => Request::get('maxarea'),
                                'featured'  => Request::get('featured')
                            ])->links()
                        }}
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
