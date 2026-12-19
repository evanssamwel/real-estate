@extends('frontend.layouts.app')

@section('content')

    <section class="ev-section ev-bg-soft">
        <div class="container">

            <div class="ev-section-header">
                <span class="ev-eyebrow">Curated Listings</span>
                <h2 class="ev-heading">Explore Properties</h2>
                <p class="ev-subheading">Filter by city or browse our full collection of homes and apartments.</p>
            </div>

            <div class="ev-city-pills">
                <a href="{{ route('property') }}" class="ev-city-pill {{ Request::is('property') ? 'active' : '' }}">All Cities</a>
                @foreach($cities as $city)
                    <a href="{{ route('property.city', $city->city_slug) }}" class="ev-city-pill {{ Request::is('property/city/'.$city->city_slug) ? 'active' : '' }}">
                        <i class="material-icons">place</i> {{ $city->city }}
                    </a>
                @endforeach
            </div>

            <div class="row ev-grid-row">
                @forelse($properties as $property)
                    @php
                        $propImg = (Storage::disk('public')->exists('property/'.$property->image) && $property->image)
                            ? Storage::url('property/'.$property->image)
                            : asset('frontend/images/real_estate.jpg');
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
                                @if($property->featured == 1)
                                    <span class="ev-badge-featured" title="Featured Residence">
                                        <i class="material-icons">star</i> Featured
                                    </span>
                                @endif
                                <div class="ev-price-tag">
                                    &dollar;{{ number_format($property->price) }}@if($property->purpose == 'rent')<small>/mo</small>@endif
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
                    <div class="col s12 center p-30">
                        <p class="ev-subheading">No properties found in this location yet.</p>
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
