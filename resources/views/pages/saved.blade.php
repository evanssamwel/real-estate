@extends('frontend.layouts.app')

@section('content')

    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Your Shortlist</span>
                <h2 class="ev-heading">Saved Residences</h2>
                <p class="ev-subheading">Keep track of the homes you love, compare details, and schedule private tours anytime.</p>
            </div>

            @if($properties && count($properties) > 0)
                <div class="row ev-grid-row" id="saved-properties-grid">
                    @foreach($properties as $property)
                        @php
                            $propImg = (Storage::disk('public')->exists('property/'.$property->image) && $property->image)
                                ? Storage::url('property/'.$property->image)
                                : asset('frontend/images/real_estate.jpg');
                        @endphp
                        <div class="col s12 m6 l4 ev-grid-col ev-saved-col" data-property-id="{{ $property->id }}">
                            <article class="card ev-prop-card">
                                <div class="card-image ev-prop-media">
                                    <a href="{{ route('property.show', $property->slug) }}">
                                        <img src="{{ $propImg }}" alt="{{ $property->title }}" loading="lazy">
                                    </a>
                                    <span class="ev-badge ev-badge-{{ $property->purpose }}">
                                        For {{ ucfirst($property->purpose) }}
                                    </span>
                                    <button type="button"
                                            class="ev-fav-btn is-saved"
                                            data-id="{{ $property->id }}"
                                            data-remove-card="true"
                                            title="Remove from Saved Homes"
                                            aria-label="Remove from Saved Homes">
                                        <i class="material-icons">favorite</i>
                                    </button>
                                    <div class="ev-price-tag">
                                        &dollar;{{ number_format($property->price) }}@if($property->purpose == 'rent')<small>/mo</small>@endif
                                    </div>
                                </div>

                                <div class="card-content ev-prop-body">
                                    <div class="ev-prop-meta-top">
                                        <span class="ev-prop-type">{{ ucfirst($property->type) }} &middot; {{ ucfirst($property->city) }}</span>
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
                    @endforeach
                </div>
            @else
                <div class="ev-detail-card center p-30 ev-empty-saved">
                    <div class="ev-service-icon m-b-15">
                        <i class="material-icons">favorite_border</i>
                    </div>
                    <h4 class="ev-heading" style="font-size:1.65rem;">No Saved Homes Yet</h4>
                    <p class="ev-subheading m-b-20">Tap the heart icon on any residence to build your personal shortlist.</p>
                    <div class="ev-hero-actions">
                        <a href="{{ route('property') }}" class="btn-large ev-btn-navy waves-effect waves-light">
                            Browse Properties
                            <i class="material-icons right">arrow_forward</i>
                        </a>
                        <a href="{{ route('map') }}" class="btn-large ev-btn-gold waves-effect waves-light">
                            Explore Map
                            <i class="material-icons right">map</i>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

@endsection
