@extends('frontend.layouts.app')

@section('content')

    <section class="ev-section ev-bg-soft">
        <div class="container">
            <div class="ev-section-header">
                <span class="ev-eyebrow">Dedicated Team</span>
                <h2 class="ev-heading">Meet Our Property Advisors</h2>
                <p class="ev-subheading">Experienced local brokers committed to transparent guidance and bespoke service.</p>
            </div>

            <div class="row ev-grid-row">
                @foreach($agents as $agent)
                    @php
                        $agentImg = (Storage::disk('public')->exists('users/'.$agent->image) && $agent->image)
                            ? Storage::url('users/'.$agent->image)
                            : asset('frontend/images/default.png');
                    @endphp
                    <div class="col s12 m6 l4 ev-grid-col">
                        <div class="ev-agent-card">
                            <div class="ev-agent-avatar">
                                <img src="{{ $agentImg }}" alt="{{ $agent->name }}">
                            </div>
                            <h3><a href="{{ route('agents.show', $agent->id) }}">{{ $agent->name }}</a></h3>
                            <span class="ev-agent-email">{{ $agent->email }}</span>
                            <p class="ev-agent-bio">{{ str_limit($agent->about ?: 'Trusted luxury real estate advisor helping clients buy, sell, and lease exceptional homes.', 120) }}</p>
                            <a href="{{ route('agents.show', $agent->id) }}" class="btn ev-btn-navy waves-effect waves-light">
                                View Portfolio
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="m-t-30 m-b-30 center">
                {{ $agents->links() }}
            </div>
        </div>
    </section>

@endsection
