<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EstateVista Real Estate') }}</title>

    <!-- Prevent Dark Mode Flash -->
    <script>
        (function() {
            try {
                if (localStorage.getItem('ev-theme') === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('frontend/css/materialize.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">

    @yield('styles')

    <link href="{{ asset('frontend/css/styles.css') }}?v=4" rel="stylesheet">
</head>

    <body class="{{ Request::is('/') ? 'home-page' : 'inner-page' }}">

        {{-- MAIN NAVIGATION BAR --}}
        @include('frontend.partials.navbar')

        {{-- SLIDER SECTION --}}
        @if(Request::is('/'))
            @include('frontend.partials.slider')
        @endif

        {{-- SEARCH BAR --}}
        @if(!Request::is('login') && !Request::is('register') && !Request::is('password/*'))
            @include('frontend.partials.search')
        @endif

        {{-- MAIN CONTENT --}}
        <div class="main">
            @yield('content')
        </div>

        {{-- FLOATING COMPARE DOCK --}}
        @php
            $compareCount = isset($comparePropertyIds) ? count($comparePropertyIds) : 0;
        @endphp
        <div class="ev-compare-dock {{ $compareCount > 0 && !Request::is('compare') ? 'is-visible' : '' }}" id="ev-compare-dock">
            <div class="ev-compare-dock-inner">
                <div class="ev-compare-dock-info">
                    <i class="material-icons">compare_arrows</i>
                    <span><strong id="ev-compare-dock-count">{{ $compareCount }}</strong> / 3 residences selected to compare</span>
                </div>
                <div class="ev-compare-dock-actions">
                    <a href="{{ route('compare') }}" class="btn ev-btn-gold waves-effect waves-light">
                        Compare Now
                        <i class="material-icons right">arrow_forward</i>
                    </a>
                    <button type="button" class="btn-flat ev-dock-clear" id="ev-compare-clear-btn">Clear</button>
                </div>
            </div>
        </div>

        {{-- FOOTER --}}
        @include('frontend.partials.footer')


        <!--JavaScript at end of body for optimized loading-->
        <script type="text/javascript" src="{{ asset('frontend/js/jquery.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('frontend/js/materialize.min.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        {!! Toastr::message() !!}
        <script>
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    toastr.error('{{ $error }}','Error',{
                        closeButton: true,
                        progressBar: true
                    });
                @endforeach
            @endif
        </script>

        @yield('scripts')

        <script>
        $(document).ready(function(){
            $('.sidenav').sidenav();

            var heroCarousel = $('.carousel.carousel-slider');
            if (heroCarousel.length) {
                heroCarousel.carousel({
                    fullWidth: true,
                    indicators: true,
                    duration: 300
                });

                setInterval(function() {
                    heroCarousel.carousel('next');
                }, 6500);

                $('.hero-nav-prev').on('click', function(e) {
                    e.preventDefault();
                    heroCarousel.carousel('prev');
                });
                $('.hero-nav-next').on('click', function(e) {
                    e.preventDefault();
                    heroCarousel.carousel('next');
                });
            }

            var city_list = <?php echo json_encode($citylist); ?>;
            $('input.autocomplete').autocomplete({
                data: city_list
            });

            $(".dropdown-trigger").dropdown({
                coverTrigger: false,
                constrainWidth: false
            });

            $('.tooltipped').tooltip();

            // DARK MODE SWITCHER
            function syncThemeIcons() {
                var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                $('.ev-theme-toggle i.material-icons').text(isDark ? 'wb_sunny' : 'brightness_2');
                $('.ev-theme-toggle').attr('title', isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode');
            }
            syncThemeIcons();

            $(document).on('click', '.ev-theme-toggle', function(e) {
                e.preventDefault();
                var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                if (isDark) {
                    document.documentElement.removeAttribute('data-theme');
                    try { localStorage.setItem('ev-theme', 'light'); } catch (err) {}
                } else {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    try { localStorage.setItem('ev-theme', 'dark'); } catch (err) {}
                }
                syncThemeIcons();
            });

            // GLOBAL FAVORITE / WISHLIST TOGGLE
            $(document).on('click', '.ev-fav-btn, .ev-fav-inline, .ev-detail-fav-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var btn = $(this);
                var propId = btn.data('id');
                if (!propId || btn.data('busy')) return;
                btn.data('busy', true);

                $.ajax({
                    type: 'POST',
                    url: '/property/' + propId + '/favorite',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        var icon = res.saved ? 'favorite' : 'favorite_border';
                        $('[data-id="' + propId + '"].ev-fav-btn, [data-id="' + propId + '"].ev-fav-inline, [data-id="' + propId + '"].ev-detail-fav-btn').each(function() {
                            $(this).toggleClass('is-saved', !!res.saved);
                            $(this).find('i.material-icons').text(icon);
                            if ($(this).hasClass('ev-detail-fav-btn')) {
                                $(this).find('.ev-fav-label').text(res.saved ? 'Saved' : 'Save');
                            }
                        });

                        var badge = $('#ev-nav-saved-count');
                        badge.text(res.count);
                        badge.toggleClass('is-empty', res.count <= 0);

                        if (!res.saved && btn.data('remove-card')) {
                            btn.closest('.ev-saved-col').fadeOut(220, function() {
                                $(this).remove();
                                if ($('.ev-saved-col').length === 0) {
                                    location.reload();
                                }
                            });
                        }

                        if (res.message) {
                            M.toast({ html: res.message, classes: 'ev-toast' });
                        }
                    },
                    error: function() {
                        M.toast({ html: 'Could not update Saved Homes.', classes: 'red darken-3' });
                    },
                    complete: function() {
                        btn.data('busy', false);
                    }
                });
            });

            // GLOBAL PROPERTY COMPARISON TOGGLE
            $(document).on('click', '.ev-compare-btn, .ev-detail-compare-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var btn = $(this);
                var propId = btn.data('id');
                if (!propId || btn.data('busy')) return;
                btn.data('busy', true);

                $.ajax({
                    type: 'POST',
                    url: '/property/' + propId + '/compare',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        if (btn.data('reload')) {
                            location.reload();
                            return;
                        }
                        if (!res.max_reached) {
                            $('[data-id="' + propId + '"].ev-compare-btn, [data-id="' + propId + '"].ev-detail-compare-btn').each(function() {
                                $(this).toggleClass('is-comparing', !!res.comparing);
                                if ($(this).hasClass('ev-detail-compare-btn')) {
                                    $(this).find('.ev-cmp-label').text(res.comparing ? 'Comparing' : 'Compare');
                                }
                            });
                        }

                        $('#ev-compare-dock-count').text(res.count);
                        $('#ev-compare-dock').toggleClass('is-visible', res.count > 0);

                        if (res.message) {
                            M.toast({ html: res.message, classes: res.max_reached ? 'amber darken-4' : 'ev-toast' });
                        }
                    },
                    error: function() {
                        M.toast({ html: 'Could not update comparison list.', classes: 'red darken-3' });
                    },
                    complete: function() {
                        btn.data('busy', false);
                    }
                });
            });

            // CLEAR COMPARE DOCK
            $('#ev-compare-clear-btn').on('click', function() {
                $.ajax({
                    type: 'POST',
                    url: '/compare/clear',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function() {
                        $('.ev-compare-btn, .ev-detail-compare-btn').removeClass('is-comparing');
                        $('.ev-detail-compare-btn .ev-cmp-label').text('Compare');
                        $('#ev-compare-dock-count').text('0');
                        $('#ev-compare-dock').removeClass('is-visible');
                        M.toast({ html: 'Comparison list cleared', classes: 'ev-toast' });
                    }
                });
            });
        });
        </script>

    </body>
</html>
