@extends('frontend.layouts.app')

@section('content')

    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Smart Decision Tool</span>
                <h2 class="ev-heading">Compare Residences Side-by-Side</h2>
                <p class="ev-subheading">Evaluate pricing, price per square foot, dimensions, ratings, and amenities across up to 3 homes.</p>
            </div>

            @if($properties && count($properties) > 0)
                @php
                    $bestArea = $properties->max('area');
                    $lowestPps = $properties->filter(function ($p) { return $p->area > 0; })->min(function ($p) { return $p->price / $p->area; });
                @endphp

                <div class="ev-compare-topbar">
                    <span>Comparing <strong>{{ count($properties) }}</strong> of 3 residences</span>
                    <div class="ev-compare-top-actions">
                        <a href="{{ route('property') }}" class="btn ev-btn-navy">
                            <i class="material-icons left">add</i> Add Another
                        </a>
                        <form action="{{ route('compare.clear') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-flat ev-reset-link">Clear All</button>
                        </form>
                    </div>
                </div>

                <div class="ev-compare-table-wrap">
                    <table class="ev-compare-table">
                        <thead>
                            <tr>
                                <th class="ev-compare-label-col">Residence</th>
                                @foreach($properties as $property)
                                    @php
                                        $propImg = (Storage::disk('public')->exists('property/'.$property->image) && $property->image)
                                            ? Storage::url('property/'.$property->image)
                                            : asset('frontend/images/real_estate.jpg');
                                    @endphp
                                    <th class="ev-compare-prop-col">
                                        <div class="ev-compare-card-head">
                                            <button type="button"
                                                    class="ev-compare-remove ev-compare-btn is-comparing"
                                                    data-id="{{ $property->id }}"
                                                    data-reload="true"
                                                    title="Remove from comparison">
                                                <i class="material-icons">close</i>
                                            </button>
                                            <a href="{{ route('property.show', $property->slug) }}">
                                                <img src="{{ $propImg }}" alt="{{ $property->title }}">
                                            </a>
                                            <h4><a href="{{ route('property.show', $property->slug) }}">{{ str_limit($property->title, 38) }}</a></h4>
                                            <div class="ev-compare-price">
                                                &dollar;{{ number_format($property->price) }}{{ $property->purpose == 'rent' ? '/mo' : '' }}
                                            </div>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ev-compare-row-label">Listing Type</td>
                                @foreach($properties as $property)
                                    <td>
                                        <span class="ev-pill-muted">{{ ucfirst($property->type) }}</span>
                                        <span class="ev-pill-gold">For {{ ucfirst($property->purpose) }}</span>
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="ev-compare-row-label">Price / Sq Ft</td>
                                @foreach($properties as $property)
                                    @php
                                        $pps = $property->area > 0 ? ($property->price / $property->area) : 0;
                                        $isBestVal = $lowestPps && abs($pps - $lowestPps) < 0.01 && count($properties) > 1;
                                    @endphp
                                    <td>
                                        <strong>&dollar;{{ number_format($pps, $property->purpose == 'rent' ? 2 : 0) }}</strong> / sqft
                                        @if($isBestVal)
                                            <span class="ev-best-tag">Best Value</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="ev-compare-row-label">Location</td>
                                @foreach($properties as $property)
                                    <td><strong>{{ $property->city }}</strong><br><small class="ev-muted-txt">{{ $property->address }}</small></td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="ev-compare-row-label">Bedrooms</td>
                                @foreach($properties as $property)
                                    <td><strong>{{ $property->bedroom }}</strong> Beds</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="ev-compare-row-label">Bathrooms</td>
                                @foreach($properties as $property)
                                    <td><strong>{{ $property->bathroom }}</strong> Baths</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="ev-compare-row-label">Floor Area</td>
                                @foreach($properties as $property)
                                    <td>
                                        <strong>{{ number_format($property->area) }}</strong> Sq Ft
                                        @if($property->area == $bestArea && count($properties) > 1)
                                            <span class="ev-best-tag">Largest</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="ev-compare-row-label">Client Rating</td>
                                @foreach($properties as $property)
                                    @php
                                        $avg = $property->rating->count() ? round($property->rating->avg('rating'), 1) : null;
                                    @endphp
                                    <td>
                                        @if($avg)
                                            <span class="ev-rating-pill"><i class="material-icons">star</i> {{ $avg }} / 5.0</span>
                                        @else
                                            <span class="ev-muted-txt">Not rated yet</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="ev-compare-row-label">Advisor</td>
                                @foreach($properties as $property)
                                    <td>{{ $property->user ? $property->user->name : 'EstateVista Team' }}</td>
                                @endforeach
                            </tr>

                            @foreach($allFeatureNames as $featureName)
                                <tr>
                                    <td class="ev-compare-row-label">{{ $featureName }}</td>
                                    @foreach($properties as $property)
                                        @php
                                            $hasFeat = $property->features->contains('name', $featureName);
                                        @endphp
                                        <td>
                                            @if($hasFeat)
                                                <i class="material-icons ev-check-yes">check_circle</i>
                                            @else
                                                <i class="material-icons ev-check-no">remove</i>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach

                            <tr>
                                <td class="ev-compare-row-label">Action</td>
                                @foreach($properties as $property)
                                    <td>
                                        <a href="{{ route('property.show', $property->slug) }}" class="btn ev-btn-gold waves-effect waves-light">
                                            View Details
                                        </a>
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="ev-detail-card center p-30 ev-empty-saved">
                    <div class="ev-service-icon m-b-15">
                        <i class="material-icons">compare_arrows</i>
                    </div>
                    <h4 class="ev-heading" style="font-size:1.65rem;">No Residences Selected Yet</h4>
                    <p class="ev-subheading m-b-20">Click the compare arrows icon on up to 3 listings to compare pricing, space, and features side-by-side.</p>
                    <a href="{{ route('property') }}" class="btn-large ev-btn-navy waves-effect waves-light">
                        Browse Properties
                        <i class="material-icons right">arrow_forward</i>
                    </a>
                </div>
            @endif
        </div>
    </section>

@endsection
