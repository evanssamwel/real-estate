<div class="navbar-fixed">
    <nav class="ev-navbar">
        <div class="container">
            <div class="nav-wrapper">

                <a href="<?php echo e(route('home')); ?>" class="brand-logo ev-brand">
                    <span class="ev-brand-icon"><i class="material-icons">apartment</i></span>
                    <span class="ev-brand-text">
                        <?php if(isset($navbarsettings[0]) && $navbarsettings[0]['name']): ?>
                            <?php echo e($navbarsettings[0]['name']); ?>

                        <?php else: ?>
                            EstateVista
                        <?php endif; ?>
                    </span>
                </a>
                <a href="#" data-target="mobile-demo" class="sidenav-trigger">
                    <i class="material-icons">menu</i>
                </a>

                <ul class="right hide-on-med-and-down ev-nav-links">
                    <li class="<?php echo e(Request::is('/') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('home')); ?>">Home</a>
                    </li>

                    <li class="<?php echo e(Request::is('property*') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('property')); ?>">Properties</a>
                    </li>

                    <li class="<?php echo e(Request::is('agents*') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('agents')); ?>">Advisors</a>
                    </li>

                    <li class="<?php echo e(Request::is('gallery') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('gallery')); ?>">Gallery</a>
                    </li>

                    <li class="<?php echo e(Request::is('blog*') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('blog')); ?>">Journal</a>
                    </li>

                    <li class="<?php echo e(Request::is('contact') ? 'active' : ''); ?>">
                        <a href="<?php echo e(route('contact')); ?>">Contact</a>
                    </li>

                    <?php if(auth()->guard()->guest()): ?>
                        <li class="ev-nav-auth-sep">
                            <a href="<?php echo e(route('login')); ?>" class="ev-nav-signin">Sign In</a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('register')); ?>" class="btn ev-btn-gold waves-effect waves-light">Get Started</a>
                        </li>
                    <?php else: ?>
                        <li>
                            <a class="dropdown-trigger ev-user-trigger" href="#!" data-target="dropdown-auth-frontend">
                                <i class="material-icons left">account_circle</i>
                                <?php echo e(ucfirst(Auth::user()->username)); ?>

                                <i class="material-icons right">arrow_drop_down</i>
                            </a>
                        </li>

                        <ul id="dropdown-auth-frontend" class="dropdown-content ev-dropdown">
                            <li>
                                <?php if(Auth::user()->role->id == 1): ?>
                                    <a href="<?php echo e(route('admin.dashboard')); ?>">
                                        <i class="material-icons">dashboard</i>Dashboard
                                    </a>
                                <?php elseif(Auth::user()->role->id == 2): ?>
                                    <a href="<?php echo e(route('agent.dashboard')); ?>">
                                        <i class="material-icons">dashboard</i>Dashboard
                                    </a>
                                <?php elseif(Auth::user()->role->id == 3): ?>
                                    <a href="<?php echo e(route('user.dashboard')); ?>">
                                        <i class="material-icons">person</i>Profile
                                    </a>
                                <?php endif; ?>
                            </li>
                            <li>
                                <a class="dropdownitem" href="<?php echo e(route('logout')); ?>"
                                    onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();">
                                    <i class="material-icons">power_settings_new</i><?php echo e(__('Logout')); ?>

                                </a>

                                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                                    <?php echo csrf_field(); ?>
                                </form>
                            </li>
                        </ul>

                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <ul class="sidenav" id="mobile-demo">
        <li class="<?php echo e(Request::is('/') ? 'active' : ''); ?>">
            <a href="<?php echo e(route('home')); ?>">Home</a>
        </li>
        <li class="<?php echo e(Request::is('property*') ? 'active' : ''); ?>">
            <a href="<?php echo e(route('property')); ?>">Properties</a>
        </li>
        <li class="<?php echo e(Request::is('agents*') ? 'active' : ''); ?>">
            <a href="<?php echo e(route('agents')); ?>">Advisors</a>
        </li>
        <li class="<?php echo e(Request::is('gallery') ? 'active' : ''); ?>">
            <a href="<?php echo e(route('gallery')); ?>">Gallery</a>
        </li>
        <li class="<?php echo e(Request::is('blog*') ? 'active' : ''); ?>">
            <a href="<?php echo e(route('blog')); ?>">Journal</a>
        </li>
        <li class="<?php echo e(Request::is('contact') ? 'active' : ''); ?>">
            <a href="<?php echo e(route('contact')); ?>">Contact</a>
        </li>
        <li><div class="divider"></div></li>
        <?php if(auth()->guard()->guest()): ?>
            <li><a href="<?php echo e(route('login')); ?>">Sign In</a></li>
            <li><a href="<?php echo e(route('register')); ?>">Get Started</a></li>
        <?php else: ?>
            <li>
                <?php if(Auth::user()->role->id == 1): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
                <?php elseif(Auth::user()->role->id == 2): ?>
                    <a href="<?php echo e(route('agent.dashboard')); ?>">Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo e(route('user.dashboard')); ?>">Profile</a>
                <?php endif; ?>
            </li>
        <?php endif; ?>
    </ul>

</div>
