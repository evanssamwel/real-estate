<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EstateVista Real Estate') }}</title>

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

    <link href="{{ asset('frontend/css/styles.css') }}?v=3" rel="stylesheet">
</head>

    <body class="{{ Request::is('/') ? 'home-page' : 'inner-page' }}">

        {{-- MAIN NAVIGATION BAR --}}
        @include('frontend.partials.navbar')

        {{-- SLIDER SECTION --}}
        @if(Request::is('/'))
            @include('frontend.partials.slider')
        @endif

        {{-- SEARCH BAR --}}
        @include('frontend.partials.search')

        {{-- MAIN CONTENT --}}
        <div class="main">
            @yield('content')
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
        });
        </script>

    </body>
</html>
