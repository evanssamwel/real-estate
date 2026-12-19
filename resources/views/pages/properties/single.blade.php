@extends('frontend.layouts.app')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map {
        height: 360px;
        width: 100%;
        border-radius: 0 0 12px 12px;
        z-index: 1;
    }

    .jssorl-009-spin img {
        animation-name: jssorl-009-spin;
        animation-duration: 1.6s;
        animation-iteration-count: infinite;
        animation-timing-function: linear;
    }

    @keyframes jssorl-009-spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .jssora106 {display:block;position:absolute;cursor:pointer;}
    .jssora106 .c {fill:#fff;opacity:.75;}
    .jssora106 .a {fill:none;stroke:#0F172A;stroke-width:350;stroke-miterlimit:10;}
    .jssora106:hover .c {opacity:.95;}
    .jssora106:hover .a {opacity:1;}
    .jssora106.jssora106dn .c {opacity:.5;}
    .jssora106.jssora106ds {opacity:.3;pointer-events:none;}

    .jssort101 .p {position: absolute;top:0;left:0;box-sizing:border-box;background:#0F172A;}
    .jssort101 .p .cv {position:relative;top:0;left:0;width:100%;height:100%;box-sizing:border-box;z-index:1;}
    .jssort101 .a {fill:none;stroke:#fff;stroke-width:400;stroke-miterlimit:10;visibility:hidden;}
    .jssort101 .p:hover .cv, .jssort101 .p.pdn .cv {border:none;border-color:transparent;}
    .jssort101 .p:hover{padding:2px;}
    .jssort101 .p:hover .cv {background-color:rgba(15,23,42,0.5);opacity:.35;}
    .jssort101 .p:hover.pdn{padding:0;}
    .jssort101 .p:hover.pdn .cv {border:2px solid #C89B54;background:none;opacity:.35;}
    .jssort101 .pav .cv {border:2px solid #C89B54;opacity:1;}
    .jssort101 .pav .a, .jssort101 .p:hover .a {visibility:visible;}
    .jssort101 .t {position:absolute;top:0;left:0;width:100%;height:100%;border:none;opacity:.7;object-fit:cover;}
    .jssort101 .pav .t, .jssort101 .p:hover .t{opacity:1;}
</style>
@endsection

@section('content')

    @php
        $isSaved = isset($savedPropertyIds) && in_array($property->id, $savedPropertyIds);
        $isComparing = isset($comparePropertyIds) && in_array($property->id, $comparePropertyIds);
        $ppsqft = $property->area > 0 ? round($property->price / $property->area, $property->purpose == 'rent' ? 2 : 0) : null;
    @endphp

    <!-- SINGLE PROPERTY SECTION -->
    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-detail-header">
                <div>
                    <div class="ev-detail-badges">
                        <span class="ev-badge ev-badge-{{ $property->purpose }}">For {{ ucfirst($property->purpose) }}</span>
                        <span class="ev-pill-muted">{{ ucfirst($property->type) }}</span>
                        @if($property->featured == 1)
                            <span class="ev-pill-gold"><i class="material-icons">star</i> Featured</span>
                        @endif
                    </div>
                    <h1 class="ev-detail-title">{{ $property->title }}</h1>
                    <div class="ev-prop-location ev-detail-loc">
                        <i class="material-icons">place</i>
                        <span>{{ $property->address }}, {{ $property->city }}</span>
                    </div>
                </div>
                <div class="ev-detail-price-box">
                    <div class="ev-detail-price">
                        &dollar;{{ number_format($property->price) }}@if($property->purpose == 'rent')<small>/mo</small>@endif
                        @if($ppsqft)
                            <span class="ev-detail-ppsqft">&dollar;{{ number_format($ppsqft, $property->purpose == 'rent' ? 2 : 0) }} / sqft</span>
                        @endif
                    </div>
                    <div class="ev-detail-specs">
                        <span><i class="material-icons">hotel</i> {{ $property->bedroom }} Beds</span>
                        <span><i class="material-icons">hot_tub</i> {{ $property->bathroom }} Baths</span>
                        <span><i class="material-icons">straighten</i> {{ number_format($property->area) }} Sq Ft</span>
                    </div>
                    <div class="ev-detail-actions">
                        <button type="button" class="ev-action-pill ev-detail-fav-btn {{ $isSaved ? 'is-saved' : '' }}" data-id="{{ $property->id }}">
                            <i class="material-icons">{{ $isSaved ? 'favorite' : 'favorite_border' }}</i>
                            <span class="ev-fav-label">{{ $isSaved ? 'Saved' : 'Save' }}</span>
                        </button>
                        <button type="button" class="ev-action-pill ev-detail-compare-btn {{ $isComparing ? 'is-comparing' : '' }}" data-id="{{ $property->id }}">
                            <i class="material-icons">compare_arrows</i>
                            <span class="ev-cmp-label">{{ $isComparing ? 'Comparing' : 'Compare' }}</span>
                        </button>
                        <button type="button" class="ev-action-pill" id="ev-share-btn">
                            <i class="material-icons">share</i>
                            <span>Share</span>
                        </button>
                        <button type="button" class="ev-action-pill" onclick="window.print()">
                            <i class="material-icons">print</i>
                            <span>Print</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col s12 m8">
                    @if(!$property->gallery->isEmpty())
                        <div class="ev-detail-card ev-slider-box">
                            @include('pages.properties.slider')
                        </div>
                    @else
                        @php
                            $propImg = (Storage::disk('public')->exists('property/'.$property->image) && $property->image)
                                ? Storage::url('property/'.$property->image)
                                : asset('frontend/images/real_estate.jpg');
                        @endphp
                        <div class="ev-detail-card ev-single-hero-img">
                            <img src="{{ $propImg }}" alt="{{ $property->title }}">
                        </div>
                    @endif

                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head">
                            <h5>About This Residence</h5>
                        </div>
                        <div class="ev-detail-card-body ev-prose">
                            {!! $property->description !!}
                        </div>
                    </div>

                    @if($property->features && count($property->features) > 0)
                        <div class="ev-detail-card">
                            <div class="ev-detail-card-head">
                                <h5>Key Features &amp; Amenities</h5>
                            </div>
                            <div class="ev-detail-card-body">
                                <div class="ev-feature-grid">
                                    @foreach($property->features as $feature)
                                        <div class="ev-feature-item">
                                            <i class="material-icons">check_circle</i>
                                            <span>{{ $feature->name }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- INTERACTIVE PAYMENT / LEASE ESTIMATOR -->
                    <div class="ev-detail-card" id="ev-calculator-card">
                        <div class="ev-detail-card-head ev-flex-between">
                            <h5>
                                <i class="material-icons left" style="color:var(--ev-gold-dark);font-size:20px;margin-right:8px;">calculate</i>
                                {{ $property->purpose == 'rent' ? 'Monthly Lease Estimator' : 'Interactive Mortgage Calculator' }}
                            </h5>
                            <span class="ev-pill-muted">Live Estimate</span>
                        </div>
                        <div class="ev-detail-card-body">
                            @if($property->purpose == 'rent')
                                <div class="ev-calc-summary">
                                    <div>
                                        <span class="ev-calc-label">Estimated Monthly Total</span>
                                        <div class="ev-calc-total" id="ev-rent-monthly">&dollar;{{ number_format($property->price + 185) }}<small>/mo</small></div>
                                    </div>
                                    <div class="ev-calc-breakdown-pills">
                                        <span><strong>Base Rent:</strong> &dollar;{{ number_format($property->price) }}</span>
                                        <span><strong>Est. Utilities:</strong> &dollar;185</span>
                                        <span><strong>Security Deposit (1 mo):</strong> &dollar;{{ number_format($property->price) }}</span>
                                        <span><strong>12-Month Lease Total:</strong> &dollar;{{ number_format($property->price * 12) }}</span>
                                    </div>
                                </div>
                            @else
                                <div class="ev-calc-summary">
                                    <div>
                                        <span class="ev-calc-label">Estimated Monthly Payment</span>
                                        <div class="ev-calc-total" id="ev-mort-total">&dollar;0<small>/mo</small></div>
                                    </div>
                                    <div class="ev-calc-breakdown-pills">
                                        <span><i class="ev-dot ev-dot-pi"></i> Principal &amp; Interest: <strong id="ev-mort-pi">$0</strong></span>
                                        <span><i class="ev-dot ev-dot-tax"></i> Property Tax: <strong id="ev-mort-tax">$0</strong></span>
                                        <span><i class="ev-dot ev-dot-ins"></i> Insurance: <strong id="ev-mort-ins">$0</strong></span>
                                    </div>
                                </div>

                                <div class="ev-calc-bar">
                                    <div class="ev-bar-pi" id="ev-bar-pi" style="width:76%;"></div>
                                    <div class="ev-bar-tax" id="ev-bar-tax" style="width:18%;"></div>
                                    <div class="ev-bar-ins" id="ev-bar-ins" style="width:6%;"></div>
                                </div>

                                <div class="row m-b-0 m-t-20">
                                    <div class="col s12 m4">
                                        <label class="ev-form-label">Down Payment (<span id="ev-dp-pct-label">20</span>% &middot; <span id="ev-dp-amt-label">$0</span>)</label>
                                        <input type="range" id="ev-dp-range" min="5" max="60" step="1" value="20">
                                    </div>
                                    <div class="col s12 m4">
                                        <label class="ev-form-label">Interest Rate (<span id="ev-rate-label">6.5</span>%)</label>
                                        <input type="range" id="ev-rate-range" min="2.5" max="11" step="0.1" value="6.5">
                                    </div>
                                    <div class="col s12 m4">
                                        <label class="ev-form-label">Loan Term</label>
                                        <select id="ev-term-select" class="browser-default ev-select">
                                            <option value="30" selected>30 Years Fixed</option>
                                            <option value="20">20 Years Fixed</option>
                                            <option value="15">15 Years Fixed</option>
                                        </select>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if(Storage::disk('public')->exists('property/'.$property->floor_plan) && $property->floor_plan)
                        <div class="ev-detail-card">
                            <div class="ev-detail-card-head">
                                <h5>Floor Plan</h5>
                            </div>
                            <div class="ev-detail-card-body center">
                                <img src="{{ Storage::url('property/'.$property->floor_plan) }}" alt="{{ $property->title }} Floor Plan" class="imgresponsive materialboxed ev-floorplan-img">
                            </div>
                        </div>
                    @endif

                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head ev-flex-between">
                            <h5>Neighborhood Location</h5>
                            <a href="{{ route('map', ['city' => $property->city_slug]) }}" class="ev-read-more">
                                Open Full Map <i class="material-icons">open_in_new</i>
                            </a>
                        </div>
                        <div id="map"></div>
                    </div>

                    @if($videoembed)
                        <div class="ev-detail-card">
                            <div class="ev-detail-card-head">
                                <h5>Video Walkthrough</h5>
                            </div>
                            <div class="ev-detail-card-body center">
                                {!! $videoembed !!}
                            </div>
                        </div>
                    @endif

                    @if($property->nearby)
                        <div class="ev-detail-card">
                            <div class="ev-detail-card-head">
                                <h5>Nearby Highlights</h5>
                            </div>
                            <div class="ev-detail-card-body ev-prose">
                                {!! $property->nearby !!}
                            </div>
                        </div>
                    @endif

                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head ev-flex-between">
                            <h5>{{ $property->comments_count }} Comments &amp; Reviews</h5>
                            @auth
                                <div id="rateYo"></div>
                            @endauth
                        </div>
                        <div class="ev-detail-card-body">
                            @foreach($property->comments as $comment)
                                @if($comment->parent_id == NULL)
                                    @php
                                        $cImg = ($comment->users && Storage::disk('public')->exists('users/'.$comment->users->image))
                                            ? Storage::url('users/'.$comment->users->image)
                                            : asset('frontend/images/default.png');
                                    @endphp
                                    <div class="comment">
                                        <div class="author-image">
                                            <span style="background-image:url('{{ $cImg }}');"></span>
                                        </div>
                                        <div class="content">
                                            <div class="author-name">
                                                <strong>{{ $comment->users->name }}</strong>
                                                <span class="time">{{ $comment->created_at->diffForHumans() }}</span>

                                                @auth
                                                    <span id="commentreplay" class="right replay" data-commentid="{{ $comment->id }}">Reply</span>
                                                @endauth
                                            </div>
                                            <div class="author-comment">
                                                {{ $comment->body }}
                                            </div>
                                        </div>
                                        <div id="procomment-{{ $comment->id }}"></div>
                                    </div>
                                @endif

                                @foreach($comment->children as $commentchildren)
                                    @php
                                        $ccImg = ($commentchildren->users && Storage::disk('public')->exists('users/'.$commentchildren->users->image))
                                            ? Storage::url('users/'.$commentchildren->users->image)
                                            : asset('frontend/images/default.png');
                                    @endphp
                                    <div class="comment children">
                                        <div class="author-image">
                                            <span style="background-image:url('{{ $ccImg }}');"></span>
                                        </div>
                                        <div class="content">
                                            <div class="author-name">
                                                <strong>{{ $commentchildren->users->name }}</strong>
                                                <span class="time">{{ $commentchildren->created_at->diffForHumans() }}</span>
                                            </div>
                                            <div class="author-comment">
                                                {{ $commentchildren->body }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endforeach

                            @auth
                                <div class="comment-box m-l-0">
                                    <h6>Leave a comment</h6>
                                    <form action="{{ route('property.comment',$property->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="parent" value="0">
                                        <textarea name="body" class="materialize-textarea" placeholder="Share your thoughts or ask a question about this property..."></textarea>
                                        <button type="submit" class="btn ev-btn-navy">Post Comment</button>
                                    </form>
                                </div>
                            @endauth

                            @guest
                                <div class="comment-login p-t-15">
                                    <p class="grey-text text-darken-1">Sign in to rate this residence or post a comment.</p>
                                    <a href="{{ route('login') }}" class="btn ev-btn-navy">Sign In</a>
                                </div>
                            @endguest
                        </div>
                    </div>
                </div>

                <div class="col s12 m4">
                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head">
                            <h5>Listing Advisor</h5>
                        </div>
                        <div class="ev-detail-card-body">
                            @if($property->user)
                                @php
                                    $agentImg = (Storage::disk('public')->exists('users/'.$property->user->image) && $property->user->image)
                                        ? Storage::url('users/'.$property->user->image)
                                        : asset('frontend/images/default.png');
                                @endphp
                                <div class="ev-sidebar-agent">
                                    <img src="{{ $agentImg }}" alt="{{ $property->user->name }}">
                                    <div>
                                        <h6>{{ $property->user->name }}</h6>
                                        <span>{{ $property->user->email }}</span>
                                    </div>
                                </div>
                                <p class="ev-sidebar-agent-bio">{{ $property->user->about }}</p>
                                <a href="{{ route('agents.show', $property->agent_id) }}" class="ev-read-more m-b-15">
                                    View Advisor Profile <i class="material-icons">arrow_forward</i>
                                </a>

                                <div class="ev-sidebar-tabs">
                                    <button type="button" class="ev-tab-btn active" data-tab="ev-tab-tour">
                                        <i class="material-icons">event</i> Schedule Tour
                                    </button>
                                    <button type="button" class="ev-tab-btn" data-tab="ev-tab-message">
                                        <i class="material-icons">mail_outline</i> Message
                                    </button>
                                </div>

                                <!-- SCHEDULE A PRIVATE TOUR TAB -->
                                <div class="ev-tab-pane active" id="ev-tab-tour">
                                    <form class="ev-tour-form ev-contact-form" method="POST">
                                        @csrf
                                        <input type="hidden" name="agent_id" value="{{ $property->user->id }}">
                                        <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                                        <input type="hidden" name="property_id" value="{{ $property->id }}">
                                        <input type="hidden" name="tour_mode" id="ev-tour-mode-input" value="In-Person Tour">

                                        <div class="ev-tour-mode-group">
                                            <button type="button" class="ev-mode-pill active" data-mode="In-Person Tour">
                                                <i class="material-icons">directions_walk</i> In-Person
                                            </button>
                                            <button type="button" class="ev-mode-pill" data-mode="Live Video Tour">
                                                <i class="material-icons">videocam</i> Video Tour
                                            </button>
                                        </div>

                                        <div class="row m-b-0">
                                            <div class="col s6 p-l-0">
                                                <label class="ev-form-label">Preferred Date</label>
                                                <input type="date" id="ev-tour-date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                            </div>
                                            <div class="col s6 p-r-0">
                                                <label class="ev-form-label">Time Slot</label>
                                                <select id="ev-tour-time" class="browser-default ev-select" style="height:40px;">
                                                    <option value="Morning (10:00 AM)">10:00 AM</option>
                                                    <option value="Midday (1:00 PM)" selected>1:00 PM</option>
                                                    <option value="Afternoon (4:00 PM)">4:00 PM</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="box m-t-10"><input type="text" name="name" placeholder="Your Name" value="{{ auth()->check() ? auth()->user()->name : '' }}" required></div>
                                        <div class="box"><input type="email" name="email" placeholder="Your Email" value="{{ auth()->check() ? auth()->user()->email : '' }}" required></div>
                                        <div class="box"><input type="tel" name="phone" placeholder="Your Phone" required></div>
                                        <input type="hidden" name="message" id="ev-tour-compiled-msg" value="">

                                        <div class="box m-t-10">
                                            <button id="toursubmitbtn" class="btn ev-btn-gold waves-effect waves-light w100" type="submit">
                                                Request Private Tour
                                                <i class="material-icons right">event_available</i>
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- DIRECT MESSAGE TAB -->
                                <div class="ev-tab-pane" id="ev-tab-message">
                                    <form class="agent-message-box ev-contact-form" action="" method="POST">
                                        @csrf
                                        <input type="hidden" name="agent_id" value="{{ $property->user->id }}">
                                        <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                                        <input type="hidden" name="property_id" value="{{ $property->id }}">

                                        <div class="box"><input type="text" name="name" placeholder="Your Name" value="{{ auth()->check() ? auth()->user()->name : '' }}" required></div>
                                        <div class="box"><input type="email" name="email" placeholder="Your Email" value="{{ auth()->check() ? auth()->user()->email : '' }}" required></div>
                                        <div class="box"><input type="tel" name="phone" placeholder="Your Phone" required></div>
                                        <div class="box"><textarea name="message" rows="3" placeholder="I have a question about this property..." required></textarea></div>
                                        <div class="box m-t-10">
                                            <button id="msgsubmitbtn" class="btn ev-btn-navy waves-effect waves-light w100" type="submit">
                                                Send Message
                                                <i class="material-icons right">send</i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="ev-detail-card">
                        <div class="ev-detail-card-head">
                            <h5>Browse by City</h5>
                        </div>
                        <div class="ev-detail-card-body">
                            <div class="ev-city-pills ev-city-pills-left">
                                @foreach($cities as $city)
                                    <a class="ev-city-pill" href="{{ route('property.city', $city->city_slug) }}">
                                        {{ $city->city }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    @if($relatedproperty && count($relatedproperty) > 0)
                        <div class="ev-detail-card">
                            <div class="ev-detail-card-head">
                                <h5>Similar Residences</h5>
                            </div>
                            <div class="ev-detail-card-body">
                                @foreach($relatedproperty as $property_related)
                                    @php
                                        $relImg = (Storage::disk('public')->exists('property/'.$property_related->image) && $property_related->image)
                                            ? Storage::url('property/'.$property_related->image)
                                            : asset('frontend/images/real_estate.jpg');
                                    @endphp
                                    <a href="{{ route('property.show', $property_related->slug) }}" class="ev-related-item">
                                        <img src="{{ $relImg }}" alt="{{ $property_related->title }}">
                                        <div>
                                            <h6>{{ str_limit($property_related->title, 34) }}</h6>
                                            <strong>&dollar;{{ number_format($property_related->price) }}{{ $property_related->purpose == 'rent' ? '/mo' : '' }}</strong>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if(isset($recentlyViewed) && count($recentlyViewed) > 0)
                <div class="ev-recent-section">
                    <div class="ev-recent-head">
                        <div>
                            <span class="ev-eyebrow" style="margin-bottom:4px;">Your Browsing History</span>
                            <h3 class="ev-heading" style="font-size:1.65rem;margin:0;">Recently Viewed Residences</h3>
                        </div>
                        <a href="{{ route('compare') }}" class="ev-read-more">Compare Shortlist <i class="material-icons">compare_arrows</i></a>
                    </div>
                    <div class="row ev-grid-row">
                        @foreach($recentlyViewed as $recent)
                            @php
                                $recImg = (Storage::disk('public')->exists('property/'.$recent->image) && $recent->image)
                                    ? Storage::url('property/'.$recent->image)
                                    : asset('frontend/images/real_estate.jpg');
                            @endphp
                            <div class="col s12 m6 l3 ev-grid-col">
                                <a href="{{ route('property.show', $recent->slug) }}" class="ev-recent-card">
                                    <div class="ev-recent-thumb">
                                        <img src="{{ $recImg }}" alt="{{ $recent->title }}" loading="lazy">
                                        <span class="ev-badge ev-badge-{{ $recent->purpose }}">{{ ucfirst($recent->purpose) }}</span>
                                    </div>
                                    <div class="ev-recent-body">
                                        <div class="ev-recent-price">&dollar;{{ number_format($recent->price) }}{{ $recent->purpose == 'rent' ? '/mo' : '' }}</div>
                                        <div class="ev-recent-title">{{ str_limit($recent->title, 34) }}</div>
                                        <div class="ev-recent-meta">{{ $recent->city }} &middot; {{ $recent->bedroom }} bd &middot; {{ $recent->bathroom }} ba</div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    @php
        $rating = ($rating == null) ? 0 : $rating;
    @endphp

@endsection

@section('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        $(function(){
            $('.materialboxed').materialbox();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // SHARE LINK BUTTON
            $('#ev-share-btn').on('click', function() {
                var url = window.location.href;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(url).then(function() {
                        M.toast({ html: 'Property link copied to clipboard!', classes: 'ev-toast' });
                    });
                } else {
                    var temp = $('<input>');
                    $('body').append(temp);
                    temp.val(url).select();
                    document.execCommand('copy');
                    temp.remove();
                    M.toast({ html: 'Property link copied!', classes: 'ev-toast' });
                }
            });

            // SIDEBAR TABS (SCHEDULE TOUR vs MESSAGE)
            $('.ev-tab-btn').on('click', function() {
                var target = $(this).data('tab');
                $('.ev-tab-btn').removeClass('active');
                $(this).addClass('active');
                $('.ev-tab-pane').removeClass('active');
                $('#' + target).addClass('active');
            });

            $('.ev-mode-pill').on('click', function() {
                $('.ev-mode-pill').removeClass('active');
                $(this).addClass('active');
                $('#ev-tour-mode-input').val($(this).data('mode'));
            });

            // INTERACTIVE MORTGAGE CALCULATOR
            var homePrice = parseFloat(<?php echo json_encode((float) $property->price); ?>) || 0;
            function updateMortgage() {
                if (!$('#ev-dp-range').length) return;
                var dpPct = parseFloat($('#ev-dp-range').val());
                var rate = parseFloat($('#ev-rate-range').val());
                var years = parseInt($('#ev-term-select').val(), 10);

                var downPayment = homePrice * (dpPct / 100);
                var principal = Math.max(0, homePrice - downPayment);
                var monthlyRate = (rate / 100) / 12;
                var numPayments = years * 12;

                var pi = 0;
                if (monthlyRate > 0) {
                    pi = principal * (monthlyRate * Math.pow(1 + monthlyRate, numPayments)) / (Math.pow(1 + monthlyRate, numPayments) - 1);
                } else {
                    pi = principal / numPayments;
                }

                var tax = (homePrice * 0.011) / 12;
                var ins = (homePrice * 0.0035) / 12;
                var total = pi + tax + ins;

                $('#ev-dp-pct-label').text(dpPct);
                $('#ev-dp-amt-label').text('$' + Math.round(downPayment).toLocaleString());
                $('#ev-rate-label').text(rate.toFixed(1));
                $('#ev-mort-total').html('$' + Math.round(total).toLocaleString() + '<small>/mo</small>');
                $('#ev-mort-pi').text('$' + Math.round(pi).toLocaleString());
                $('#ev-mort-tax').text('$' + Math.round(tax).toLocaleString());
                $('#ev-mort-ins').text('$' + Math.round(ins).toLocaleString());

                if (total > 0) {
                    $('#ev-bar-pi').css('width', ((pi / total) * 100).toFixed(1) + '%');
                    $('#ev-bar-tax').css('width', ((tax / total) * 100).toFixed(1) + '%');
                    $('#ev-bar-ins').css('width', ((ins / total) * 100).toFixed(1) + '%');
                }
            }
            $('#ev-dp-range, #ev-rate-range, #ev-term-select').on('input change', updateMortgage);
            updateMortgage();

            // SCHEDULE TOUR SUBMISSION
            $(document).on('submit', '.ev-tour-form', function(e) {
                e.preventDefault();
                var mode = $('#ev-tour-mode-input').val();
                var date = $('#ev-tour-date').val();
                var time = $('#ev-tour-time').val();
                var propTitle = <?php echo json_encode($property->title); ?>;
                $('#ev-tour-compiled-msg').val('[' + mode + ' Request] Property: ' + propTitle + ' | Preferred Date: ' + date + ' at ' + time);

                var form = $(this);
                var btn = $('#toursubmitbtn');
                $.ajax({
                    type: 'POST',
                    url: "{{ route('property.message') }}",
                    data: form.serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        btn.addClass('disabled').html('Booking...<i class="material-icons right">hourglass_empty</i>');
                    },
                    success: function() {
                        M.toast({ html: mode + ' requested for ' + date + ' (' + time + ')!', classes: 'green darken-3' });
                        form[0].reset();
                    },
                    error: function(xhr) {
                        M.toast({ html: xhr.statusText || 'Could not submit tour request', classes: 'red darken-3' });
                    },
                    complete: function() {
                        btn.removeClass('disabled').html('Request Private Tour<i class="material-icons right">event_available</i>');
                    }
                });
            });

            // RATING
            if ($("#rateYo").length) {
                $("#rateYo").rateYo({
                    rating: <?php echo json_encode($rating); ?>,
                    halfStar: true,
                    starWidth: "22px",
                    ratedFill: "#C89B54"
                })
                .on("rateyo.set", function (e, data) {
                    var rating = data.rating;
                    var property_id = <?php echo json_encode($property->id); ?>;
                    var user_id = <?php echo json_encode(auth()->id()); ?>;

                    $.post("{{ route('property.rating') }}", { rating: rating, property_id: property_id, user_id: user_id }, function(data) {
                        if(data.rating && data.rating.rating){
                            M.toast({html: 'Rating: ' + data.rating.rating + ' saved!', classes:'green darken-3'});
                        }
                    });
                });
            }

            // COMMENT REPLY
            $(document).on('click','#commentreplay',function(e){
                e.preventDefault();
                var commentid = $(this).data('commentid');
                $('#procomment-'+commentid).empty().append(
                    `<div class="comment-box">
                        <form action="{{ route('property.comment',$property->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="parent" value="1">
                            <input type="hidden" name="parent_id" value="`+commentid+`">
                            <textarea name="body" class="materialize-textarea" placeholder="Write a reply..."></textarea>
                            <button type="submit" class="btn ev-btn-navy">Reply</button>
                        </form>
                    </div>`
                );
            });

            // MESSAGE
            $(document).on('submit','.agent-message-box',function(e){
                e.preventDefault();
                var data = $(this).serialize();
                var url = "{{ route('property.message') }}";
                var btn = $('#msgsubmitbtn');

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: data,
                    beforeSend: function() {
                        $(btn).addClass('disabled').html('Sending...<i class="material-icons right">hourglass_empty</i>');
                    },
                    success: function(data) {
                        if (data.message) {
                            M.toast({html: data.message, classes:'green darken-3'});
                        }
                    },
                    error: function(xhr) {
                        M.toast({html: xhr.statusText || 'Could not send message', classes: 'red darken-3'});
                    },
                    complete: function() {
                        $('form.agent-message-box')[0].reset();
                        $(btn).removeClass('disabled').html('Send Message<i class="material-icons right">send</i>');
                    },
                    dataType: 'json'
                });
            });

            // LEAFLET INTERACTIVE MAP
            var lat = parseFloat(<?php echo json_encode($property->location_latitude); ?>) || 25.7617;
            var lng = parseFloat(<?php echo json_encode($property->location_longitude); ?>) || -80.1918;
            if (typeof L !== 'undefined' && document.getElementById('map')) {
                var map = L.map('map').setView([lat, lng], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);
                L.marker([lat, lng]).addTo(map)
                    .bindPopup(<?php echo json_encode('<strong>' . $property->title . '</strong><br>' . $property->address); ?>)
                    .openPopup();
            }
        });
    </script>

    <script src="{{ asset('frontend/js/jssor.slider.min.js') }}"></script>
    <script>
        jssor_1_slider_init = function() {
            var jssor_1_SlideshowTransitions = [
                {$Duration:800,$Opacity:2}
            ];
            var jssor_1_options = {
                $AutoPlay: 1,
                $SlideshowOptions: {
                    $Class: $JssorSlideshowRunner$,
                    $Transitions: jssor_1_SlideshowTransitions,
                    $TransitionsOrder: 1
                },
                $ArrowNavigatorOptions: { $Class: $JssorArrowNavigator$ },
                $ThumbnailNavigatorOptions: {
                    $Class: $JssorThumbnailNavigator$,
                    $SpacingX: 6,
                    $SpacingY: 6
                }
            };
            var jssor_1_slider = new $JssorSlider$("jssor_1", jssor_1_options);
            var MAX_WIDTH = 980;
            function ScaleSlider() {
                var containerElement = jssor_1_slider.$Elmt.parentNode;
                var containerWidth = containerElement.clientWidth;
                if (containerWidth) {
                    var expectedWidth = Math.min(MAX_WIDTH || containerWidth, containerWidth);
                    jssor_1_slider.$ScaleWidth(expectedWidth);
                } else {
                    window.setTimeout(ScaleSlider, 30);
                }
            }
            ScaleSlider();
            $Jssor$.$AddEvent(window, "load", ScaleSlider);
            $Jssor$.$AddEvent(window, "resize", ScaleSlider);
            $Jssor$.$AddEvent(window, "orientationchange", ScaleSlider);
        };

        @if(!$property->gallery->isEmpty())
            jssor_1_slider_init();
        @endif
    </script>
@endsection
