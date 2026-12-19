@extends('frontend.layouts.app')

@section('content')

    <section class="ev-section ev-bg-soft ev-auth-section">
        <div class="container">
            <div class="ev-auth-card">
                <div class="ev-auth-visual" style="background-image:url('{{ Storage::disk('public')->exists('slider/hero-villa.jpg') ? Storage::url('slider/hero-villa.jpg') : asset('frontend/images/real_estate.jpg') }}');">
                    <div class="ev-auth-visual-overlay"></div>
                    <div class="ev-auth-visual-body">
                        <span class="ev-hero-kicker">Welcome Back</span>
                        <h2>Sign In to EstateVista</h2>
                        <p>Access your saved residences, tour requests, advisor messages, and personalized dashboard.</p>
                    </div>
                </div>

                <div class="ev-auth-form-pane">
                    <h3 class="ev-auth-title">Sign In</h3>
                    <p class="ev-auth-subtitle">Enter your credentials or choose a demo account below.</p>

                    <div class="ev-demo-fill-bar">
                        <span>Quick Demo:</span>
                        <button type="button" class="ev-demo-chip" data-email="admin@admin.com" data-pass="123456">Admin</button>
                        <button type="button" class="ev-demo-chip" data-email="agent@agent.com" data-pass="123456">Advisor</button>
                        <button type="button" class="ev-demo-chip" data-email="user@user.com" data-pass="123456">Buyer</button>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="ev-auth-field">
                            <label for="email" class="ev-form-label">{{ __('E-Mail Address') }}</label>
                            <input id="email" type="email" class="ev-input ev-input-noicon {{ $errors->has('email') ? 'is-invalid' : '' }}" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                            @if ($errors->has('email'))
                                <span class="ev-field-error">{{ $errors->first('email') }}</span>
                            @endif
                        </div>

                        <div class="ev-auth-field">
                            <label for="password" class="ev-form-label">{{ __('Password') }}</label>
                            <div class="ev-pass-wrap">
                                <input id="password" type="password" class="ev-input ev-input-noicon {{ $errors->has('password') ? 'is-invalid' : '' }}" name="password" placeholder="Enter your password" required>
                                <button type="button" class="ev-pass-toggle" data-target="#password" aria-label="Toggle password visibility">
                                    <i class="material-icons">visibility</i>
                                </button>
                            </div>
                            @if ($errors->has('password'))
                                <span class="ev-field-error">{{ $errors->first('password') }}</span>
                            @endif
                        </div>

                        <div class="ev-auth-meta-row">
                            <label>
                                <input type="checkbox" name="remember" class="filled-in" {{ old('remember') ? 'checked' : '' }} />
                                <span>{{ __('Remember Me') }}</span>
                            </label>
                            <a href="{{ route('password.request') }}" class="ev-auth-link">{{ __('Forgot Password?') }}</a>
                        </div>

                        <button type="submit" class="btn-large ev-btn-navy waves-effect waves-light w100">
                            {{ __('Sign In') }}
                            <i class="material-icons right">arrow_forward</i>
                        </button>
                    </form>

                    <div class="ev-auth-footer">
                        New to EstateVista? <a href="{{ route('register') }}" class="ev-auth-link">Create an account</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('scripts')
<script>
    $(function() {
        $('.ev-demo-chip').on('click', function() {
            $('#email').val($(this).data('email'));
            $('#password').val($(this).data('pass'));
            M.toast({ html: $(this).text() + ' demo credentials filled!', classes: 'ev-toast' });
        });

        $('.ev-pass-toggle').on('click', function() {
            var input = $($(this).data('target'));
            var isPwd = input.attr('type') === 'password';
            input.attr('type', isPwd ? 'text' : 'password');
            $(this).find('i').text(isPwd ? 'visibility_off' : 'visibility');
        });
    });
</script>
@endsection
