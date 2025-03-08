<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="index.html" class="logo d-flex align-items-center me-auto">
            <img src="assets/img/tsg-logo.png" alt="">
            <h1 class="sitename">TSG</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ url('/') }}" class="active">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li class="dropdown"><a href="registrations.html">Group Registration<i
                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="nationals.html">National </a></li>
                        <li><a href="sub-national.html">Sub-National</a></li>
                        <li><a href="regions.html">Regions</a></li>
                    </ul>
                </li>

                <li><a href="individual.html">Individual Registration</a></li>
                <li><a href="{{ route('faq') }}">Faq</a></li>
                <li><a href="{{route('home.blog')}}">Blog</a></li>
                <li><a href="pbat.html">PBAT Archievements</a></li>
                <li><a href="{{ route('fg-ministries') }}">FG Ministries</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <!-- <a class="btn-getstarted" href="about.html">Get Started</a> -->

    </div>
</header>
