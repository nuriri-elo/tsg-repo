<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="{{route('home.index')}}" class="logo d-flex align-items-center me-auto">
            <img src="assets/img/tsg-logo.png" alt="">
            <h1 class="sitename">TSG</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->is('about') ? 'active' : '' }}">About</a></li>
                <li class="dropdown">
                    <a href="#">Group Registration<i class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="{{ url('nationals') }}" class="{{ request()->is('nationals') ? 'active' : '' }}">National</a></li>
                        <li><a href="{{ url('sub-nationals') }}" class="{{ request()->is('sub-nationals') ? 'active' : '' }}">Sub-National</a></li>
                        <li><a href="{{ url('region') }}" class="{{ request()->is('region') ? 'active' : '' }}">Regions</a></li>
                    </ul>
                </li>

                <li><a href="{{ route('individual.register') }}" class="{{ request()->is('individual') ? 'active' : '' }}">Individual Registration</a></li>

                <li class="dropdown">
                    <a href="#">Events<i class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="{{ url('past-events') }}" class="{{ request()->is('past-events') ? 'active' : '' }}">Past Events</a></li>
                        <li><a href="{{ url('future-events') }}" class="{{ request()->is('future-events') ? 'active' : '' }}">Future Events</a></li>
            
                    </ul>
                </li>

                <li><a href="{{ route('faq') }}" class="{{ request()->is('faq') ? 'active' : '' }}">Faq</a></li>
                <li><a href="{{ route('home.blog') }}" class="{{ request()->is('blog') ? 'active' : '' }}">Blog</a></li>
                <li><a href="{{ route('home.pbat') }}" class="{{ request()->is('pbat') ? 'active' : '' }}">PBAT Achievements</a></li>
                <li><a href="{{ route('fg-ministries') }}" class="{{ request()->is('fg-ministries') ? 'active' : '' }}">FG Ministries</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted" href="{{route('login')}}">Login</a>

    </div>
</header>
