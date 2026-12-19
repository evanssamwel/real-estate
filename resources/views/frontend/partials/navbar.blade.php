<div class="navbar-fixed">
    <nav class="ev-navbar">
        <div class="container">
            <div class="nav-wrapper">

                <a href="{{ route('home') }}" class="brand-logo ev-brand">
                    <span class="ev-brand-icon"><i class="material-icons">apartment</i></span>
                    <span class="ev-brand-text">
                        @if(isset($navbarsettings[0]) && $navbarsettings[0]['name'])
                            {{ $navbarsettings[0]['name'] }}
                        @else
                            EstateVista
                        @endif
                    </span>
                </a>
                <a href="#" data-target="mobile-demo" class="sidenav-trigger">
                    <i class="material-icons">menu</i>
                </a>

                @php
                    $savedCount = isset($savedPropertyIds) ? count($savedPropertyIds) : 0;
                @endphp

                <ul class="right hide-on-med-and-down ev-nav-links">
                    <li class="{{ Request::is('/') ? 'active' : '' }}">
                        <a href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="{{ Request::is('property*') ? 'active' : '' }}">
                        <a href="{{ route('property') }}">Properties</a>
                    </li>

                    <li class="{{ Request::is('map') ? 'active' : '' }}">
                        <a href="{{ route('map') }}">Map</a>
                    </li>

                    <li class="{{ Request::is('compare') ? 'active' : '' }}">
                        <a href="{{ route('compare') }}">Compare</a>
                    </li>

                    <li class="{{ Request::is('agents*') ? 'active' : '' }}">
                        <a href="{{ route('agents') }}">Advisors</a>
                    </li>

                    <li class="{{ Request::is('blog*') ? 'active' : '' }}">
                        <a href="{{ route('blog') }}">Journal</a>
                    </li>

                    <li class="{{ Request::is('contact') ? 'active' : '' }}">
                        <a href="{{ route('contact') }}">Contact</a>
                    </li>

                    <li class="{{ Request::is('saved') ? 'active' : '' }}">
                        <a href="{{ route('saved') }}" class="ev-saved-nav-link" title="Saved Homes">
                            <i class="material-icons">favorite_border</i>
                            <span class="ev-saved-badge {{ $savedCount > 0 ? '' : 'is-empty' }}" id="ev-nav-saved-count">{{ $savedCount }}</span>
                        </a>
                    </li>

                    <li>
                        <a href="#!" class="ev-saved-nav-link ev-theme-toggle" title="Switch Theme" aria-label="Toggle Dark Mode">
                            <i class="material-icons">brightness_2</i>
                        </a>
                    </li>

                    @guest
                        <li class="ev-nav-auth-sep">
                            <a href="{{ route('login') }}" class="ev-nav-signin">Sign In</a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="btn ev-btn-gold waves-effect waves-light">Get Started</a>
                        </li>
                    @else
                        <li>
                            <a class="dropdown-trigger ev-user-trigger" href="#!" data-target="dropdown-auth-frontend">
                                <i class="material-icons left">account_circle</i>
                                {{ ucfirst(Auth::user()->username) }}
                                <i class="material-icons right">arrow_drop_down</i>
                            </a>
                        </li>

                        <ul id="dropdown-auth-frontend" class="dropdown-content ev-dropdown">
                            <li>
                                @if(Auth::user()->role->id == 1)
                                    <a href="{{ route('admin.dashboard') }}">
                                        <i class="material-icons">dashboard</i>Dashboard
                                    </a>
                                @elseif(Auth::user()->role->id == 2)
                                    <a href="{{ route('agent.dashboard') }}">
                                        <i class="material-icons">dashboard</i>Dashboard
                                    </a>
                                @elseif(Auth::user()->role->id == 3)
                                    <a href="{{ route('user.dashboard') }}">
                                        <i class="material-icons">person</i>Profile
                                    </a>
                                @endif
                            </li>
                            <li>
                                <a href="{{ route('saved') }}">
                                    <i class="material-icons">favorite</i>Saved Homes
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('compare') }}">
                                    <i class="material-icons">compare_arrows</i>Compare
                                </a>
                            </li>
                            <li>
                                <a class="dropdownitem" href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();">
                                    <i class="material-icons">power_settings_new</i>{{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>

                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <ul class="sidenav" id="mobile-demo">
        <li class="{{ Request::is('/') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
        <li class="{{ Request::is('property*') ? 'active' : '' }}"><a href="{{ route('property') }}">Properties</a></li>
        <li class="{{ Request::is('map') ? 'active' : '' }}"><a href="{{ route('map') }}">Map Explorer</a></li>
        <li class="{{ Request::is('compare') ? 'active' : '' }}"><a href="{{ route('compare') }}">Compare Homes</a></li>
        <li class="{{ Request::is('saved') ? 'active' : '' }}"><a href="{{ route('saved') }}">Saved Homes ({{ $savedCount }})</a></li>
        <li class="{{ Request::is('agents*') ? 'active' : '' }}"><a href="{{ route('agents') }}">Advisors</a></li>
        <li class="{{ Request::is('gallery') ? 'active' : '' }}"><a href="{{ route('gallery') }}">Gallery</a></li>
        <li class="{{ Request::is('blog*') ? 'active' : '' }}"><a href="{{ route('blog') }}">Journal</a></li>
        <li class="{{ Request::is('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}">Contact</a></li>
        <li><a href="#!" class="ev-theme-toggle"><i class="material-icons left">brightness_2</i>Toggle Dark Mode</a></li>
        <li><div class="divider"></div></li>
        @guest
            <li><a href="{{ route('login') }}">Sign In</a></li>
            <li><a href="{{ route('register') }}">Get Started</a></li>
        @else
            <li>
                @if(Auth::user()->role->id == 1)
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                @elseif(Auth::user()->role->id == 2)
                    <a href="{{ route('agent.dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('user.dashboard') }}">Profile</a>
                @endif
            </li>
        @endguest
    </ul>

</div>
