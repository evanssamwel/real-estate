@extends('frontend.layouts.app')

@section('content')

    <section class="ev-section ev-bg-soft ev-auth-section">
        <div class="container">
            <div class="ev-auth-card">
                <div class="ev-auth-visual" style="background-image:url('{{ Storage::disk('public')->exists('slider/hero-penthouse.jpg') ? Storage::url('slider/hero-penthouse.jpg') : asset('frontend/images/real_estate.jpg') }}');">
                    <div class="ev-auth-visual-overlay"></div>
                    <div class="ev-auth-visual-body">
                        <span class="ev-hero-kicker">Join EstateVista</span>
                        <h2>Create Your Account</h2>
                        <p>Save favorite residences, rate homes, schedule private viewings, or list properties as a verified advisor.</p>
                    </div>
                </div>

                <div class="ev-auth-form-pane">
                    <h3 class="ev-auth-title">Get Started</h3>
                    <p class="ev-auth-subtitle">Fill out your details below to join in seconds.</p>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="ev-auth-field">
                            <label for="name" class="ev-form-label">{{ __('Full Name') }}</label>
                            <input id="name" type="text" class="ev-input ev-input-noicon {{ $errors->has('name') ? 'is-invalid' : '' }}" name="name" value="{{ old('name') }}" placeholder="Jane Doe" required autofocus>
                            @if ($errors->has('name'))
                                <span class="ev-field-error">{{ $errors->first('name') }}</span>
                            @endif
                        </div>

                        <div class="ev-auth-field">
                            <label for="email" class="ev-form-label">{{ __('E-Mail Address') }}</label>
                            <input id="email" type="email" class="ev-input ev-input-noicon {{ $errors->has('email') ? 'is-invalid' : '' }}" name="email" value="{{ old('email') }}" placeholder="jane@example.com" required>
                            @if ($errors->has('email'))
                                <span class="ev-field-error">{{ $errors->first('email') }}</span>
                            @endif
                        </div>

                        <div class="row m-b-0">
                            <div class="col s12 m6 p-l-0 ev-auth-field">
                                <label for="password" class="ev-form-label">{{ __('Password') }}</label>
                                <input id="password" type="password" class="ev-input ev-input-noicon {{ $errors->has('password') ? 'is-invalid' : '' }}" name="password" placeholder="Min. 6 characters" required>
                                @if ($errors->has('password'))
                                    <span class="ev-field-error">{{ $errors->first('password') }}</span>
                                @endif
                            </div>

                            <div class="col s12 m6 p-r-0 ev-auth-field">
                                <label for="password-confirm" class="ev-form-label">{{ __('Confirm Password') }}</label>
                                <input id="password-confirm" type="password" class="ev-input ev-input-noicon" name="password_confirmation" placeholder="Repeat password" required>
                            </div>
                        </div>

                        <div class="ev-auth-meta-row">
                            <label>
                                <input type="checkbox" name="agent" class="filled-in" {{ old('agent') ? 'checked' : '' }} />
                                <span>Register as a Property Advisor / Agent</span>
                            </label>
                        </div>

                        <button type="submit" class="btn-large ev-btn-gold waves-effect waves-light w100">
                            {{ __('Create Account') }}
                            <i class="material-icons right">person_add</i>
                        </button>
                    </form>

                    <div class="ev-auth-footer">
                        Already have an account? <a href="{{ route('login') }}" class="ev-auth-link">Sign in</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
