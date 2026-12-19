<footer class="page-footer ev-footer">
    <div class="container">
        <div class="row">
            <div class="col m4 s12">
                <div class="ev-footer-brand">
                    <span class="ev-brand-icon"><i class="material-icons">apartment</i></span>
                    <span class="ev-brand-text">
                        @if(isset($navbarsettings[0]) && $navbarsettings[0]['name'])
                            {{ $navbarsettings[0]['name'] }}
                        @else
                            EstateVista
                        @endif
                    </span>
                </div>
                @if(isset($footersettings[0]) && $footersettings[0]['aboutus'])
                    <p class="ev-footer-bio">{{ $footersettings[0]['aboutus'] }}</p>
                @else
                    <p class="ev-footer-bio">Curated architectural residences, waterfront villas, and modern city apartments backed by trusted local advisors.</p>
                @endif
            </div>

            <div class="col m5 s12">
                <h5 class="ev-footer-heading">Recent Listings</h5>
                <ul class="ev-footer-listings">
                    @foreach($footerproperties as $property)
                        @php
                            $thumbUrl = (Storage::disk('public')->exists('property/'.$property->image) && $property->image)
                                ? Storage::url('property/'.$property->image)
                                : asset('frontend/images/real_estate.jpg');
                        @endphp
                        <li>
                            <a href="{{ route('property.show',$property->slug) }}" class="ev-footer-prop">
                                <img src="{{ $thumbUrl }}" alt="{{ $property->title }}" class="ev-footer-thumb">
                                <div>
                                    <div class="ev-footer-prop-title">{{ str_limit($property->title, 36) }}</div>
                                    <div class="ev-footer-prop-meta">
                                        &dollar;{{ number_format($property->price) }}{{ $property->purpose == 'rent' ? '/mo' : '' }}
                                        &middot; {{ $property->bedroom }} Bed &middot; {{ $property->bathroom }} Bath
                                    </div>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="col m3 s12">
                <h5 class="ev-footer-heading">Explore</h5>
                <ul class="ev-footer-menu">
                    <li><a href="{{ route('property') }}">All Properties</a></li>
                    <li><a href="{{ route('map') }}">Interactive Map</a></li>
                    <li><a href="{{ route('saved') }}">Saved Homes</a></li>
                    <li><a href="{{ route('agents') }}">Our Advisors</a></li>
                    <li><a href="{{ route('gallery') }}">Photo Gallery</a></li>
                    <li><a href="{{ route('blog') }}">Design Journal</a></li>
                    <li><a href="{{ route('contact') }}">Contact Concierge</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-copyright ev-footer-bottom">
        <div class="container">
            <div class="ev-footer-bottom-inner">
                <span>
                    @if(isset($footersettings[0]) && $footersettings[0]['footer'])
                        {{ $footersettings[0]['footer'] }}
                    @else
                        &copy; {{ date('Y') }} EstateVista Realty. All rights reserved.
                    @endif
                </span>

                <div class="ev-footer-socials">
                    @if(isset($footersettings[0]) && $footersettings[0]['facebook'])
                        <a href="{{ $footersettings[0]['facebook'] }}" target="_blank" rel="noopener">Facebook</a>
                    @endif
                    @if(isset($footersettings[0]) && $footersettings[0]['twitter'])
                        <a href="{{ $footersettings[0]['twitter'] }}" target="_blank" rel="noopener">Twitter</a>
                    @endif
                    @if(isset($footersettings[0]) && $footersettings[0]['linkedin'])
                        <a href="{{ $footersettings[0]['linkedin'] }}" target="_blank" rel="noopener">LinkedIn</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</footer>
