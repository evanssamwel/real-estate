@extends('frontend.layouts.app')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endsection

@section('content')

    <section class="ev-map-section">
        <div class="container">
            <div class="ev-map-topbar">
                <div>
                    <span class="ev-eyebrow" style="margin-bottom:4px;">Interactive Explorer</span>
                    <h2 class="ev-heading" style="font-size:1.85rem;margin-bottom:0;">Explore Residences on Map</h2>
                </div>

                <form action="{{ route('map') }}" method="GET" class="ev-map-filters">
                    <select name="city" class="browser-default ev-select" onchange="this.form.submit()">
                        <option value="">All Cities</option>
                        @foreach($cities as $c)
                            <option value="{{ $c->city_slug }}" {{ request('city') == $c->city_slug ? 'selected' : '' }}>{{ $c->city }}</option>
                        @endforeach
                    </select>

                    <select name="purpose" class="browser-default ev-select" onchange="this.form.submit()">
                        <option value="">Buy or Rent</option>
                        <option value="sale" {{ request('purpose') == 'sale' ? 'selected' : '' }}>For Sale</option>
                        <option value="rent" {{ request('purpose') == 'rent' ? 'selected' : '' }}>For Rent</option>
                    </select>

                    <select name="type" class="browser-default ev-select" onchange="this.form.submit()">
                        <option value="">All Types</option>
                        <option value="house" {{ request('type') == 'house' ? 'selected' : '' }}>House / Villa</option>
                        <option value="apartment" {{ request('type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                    </select>

                    @if(request()->hasAny(['city', 'purpose', 'type']))
                        <a href="{{ route('map') }}" class="btn-flat ev-reset-link">Reset</a>
                    @endif
                </form>
            </div>

            <div class="ev-map-layout">
                <div class="ev-map-canvas-wrap">
                    <div id="ev-explorer-map"></div>
                </div>

                <div class="ev-map-sidebar">
                    <div class="ev-map-sidebar-head">
                        <strong>{{ count($properties) }} {{ count($properties) == 1 ? 'Residence' : 'Residences' }}</strong>
                        <span>Click a listing to focus on map</span>
                    </div>

                    <div class="ev-map-list">
                        @forelse($properties as $property)
                            @php
                                $propImg = (Storage::disk('public')->exists('property/'.$property->image) && $property->image)
                                    ? Storage::url('property/'.$property->image)
                                    : asset('frontend/images/real_estate.jpg');
                                $isSaved = isset($savedPropertyIds) && in_array($property->id, $savedPropertyIds);
                            @endphp
                            <div class="ev-map-item" data-prop-id="{{ $property->id }}">
                                <div class="ev-map-item-thumb">
                                    <img src="{{ $propImg }}" alt="{{ $property->title }}">
                                    <span class="ev-badge ev-badge-{{ $property->purpose }}">
                                        {{ $property->purpose == 'rent' ? 'Rent' : 'Sale' }}
                                    </span>
                                </div>
                                <div class="ev-map-item-info">
                                    <div class="ev-map-item-top">
                                        <span class="ev-map-item-price">
                                            &dollar;{{ number_format($property->price) }}{{ $property->purpose == 'rent' ? '/mo' : '' }}
                                        </span>
                                        <button type="button"
                                                class="ev-fav-inline {{ $isSaved ? 'is-saved' : '' }}"
                                                data-id="{{ $property->id }}"
                                                title="{{ $isSaved ? 'Remove from Saved' : 'Save Home' }}">
                                            <i class="material-icons">{{ $isSaved ? 'favorite' : 'favorite_border' }}</i>
                                        </button>
                                    </div>
                                    <a href="{{ route('property.show', $property->slug) }}" class="ev-map-item-title">
                                        {{ str_limit($property->title, 38) }}
                                    </a>
                                    <div class="ev-map-item-loc">
                                        <i class="material-icons">place</i> {{ $property->city }} &middot; {{ str_limit($property->address, 26) }}
                                    </div>
                                    <div class="ev-map-item-specs">
                                        <span>{{ $property->bedroom }} bd</span> &middot;
                                        <span>{{ $property->bathroom }} ba</span> &middot;
                                        <span>{{ number_format($property->area) }} sqft</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="center p-30">
                                <p class="grey-text">No properties match your map filters.</p>
                                <a href="{{ route('map') }}" class="btn ev-btn-gold">Show All Listings</a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    $(function() {
        var listings = <?php echo json_encode($properties->map(function($p) {
            $img = (Storage::disk('public')->exists('property/'.$p->image) && $p->image)
                ? Storage::url('property/'.$p->image)
                : asset('frontend/images/real_estate.jpg');
            return [
                'id'      => $p->id,
                'title'   => $p->title,
                'slug'    => $p->slug,
                'url'     => route('property.show', $p->slug),
                'price'   => (float) $p->price,
                'purpose' => $p->purpose,
                'type'    => ucfirst($p->type),
                'city'    => $p->city,
                'address' => $p->address,
                'bedroom' => $p->bedroom,
                'bathroom'=> $p->bathroom,
                'area'    => number_format($p->area),
                'lat'     => (float) $p->location_latitude,
                'lng'     => (float) $p->location_longitude,
                'image'   => $img,
            ];
        })->values()); ?>;

        function shortPrice(price, purpose) {
            var label;
            if (price >= 1000000) {
                label = '$' + (price / 1000000).toFixed(1).replace(/\.0$/, '') + 'M';
            } else if (price >= 1000) {
                label = '$' + (price / 1000).toFixed(price >= 100000 ? 0 : 1).replace(/\.0$/, '') + 'K';
            } else {
                label = '$' + price;
            }
            return purpose === 'rent' ? (label + '/mo') : label;
        }

        var map = L.map('ev-explorer-map', { scrollWheelZoom: true }).setView([34.5, -96.0], 4);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var markers = {};
        var bounds = [];

        listings.forEach(function(item) {
            if (!item.lat || !item.lng) return;

            var icon = L.divIcon({
                className: 'ev-price-pin-wrap',
                html: '<div class="ev-price-pin" data-pin-id="' + item.id + '">' + shortPrice(item.price, item.purpose) + '</div>',
                iconSize: [78, 30],
                iconAnchor: [39, 15]
            });

            var popupHtml =
                '<div class="ev-map-popup">' +
                    '<img src="' + item.image + '" alt="' + item.title + '">' +
                    '<div class="ev-map-popup-body">' +
                        '<div class="ev-map-popup-price">$' + item.price.toLocaleString() + (item.purpose === 'rent' ? '<small>/mo</small>' : '') + '</div>' +
                        '<div class="ev-map-popup-title">' + item.title + '</div>' +
                        '<div class="ev-map-popup-meta">' + item.bedroom + ' bd &middot; ' + item.bathroom + ' ba &middot; ' + item.area + ' sqft</div>' +
                        '<a href="' + item.url + '" class="ev-map-popup-link">View Residence &rarr;</a>' +
                    '</div>' +
                '</div>';

            var marker = L.marker([item.lat, item.lng], { icon: icon }).addTo(map).bindPopup(popupHtml, { maxWidth: 260 });
            marker.on('click', function() {
                $('.ev-map-item').removeClass('is-active');
                var card = $('.ev-map-item[data-prop-id="' + item.id + '"]').addClass('is-active');
                if (card.length) {
                    card[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });

            markers[item.id] = marker;
            bounds.push([item.lat, item.lng]);
        });

        if (bounds.length === 1) {
            map.setView(bounds[0], 13);
        } else if (bounds.length > 1) {
            map.fitBounds(bounds, { padding: [50, 50] });
        }

        $('.ev-map-item').on('click', function(e) {
            if ($(e.target).closest('a, button').length) return;
            var id = $(this).data('prop-id');
            $('.ev-map-item').removeClass('is-active');
            $(this).addClass('is-active');
            if (markers[id]) {
                var latlng = markers[id].getLatLng();
                map.flyTo(latlng, 13, { duration: 0.7 });
                markers[id].openPopup();
            }
        });
    });
</script>
@endsection
