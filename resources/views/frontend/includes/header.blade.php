<div class="menubar">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid px-0">
            <a class="navbar-brand d-lg-none" href="{{ route('home') }}">
                <img src="{{ asset('logo.png') }}" alt="Tibet Trekking Tour logo" />
            </a>
            <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('tours.index') }}" id="navbarDropdownPrivateTours" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Private Tours
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownPrivateTours">
                            <a class="dropdown-item" href="{{ route('tours.index', ['destination' => 'lhasa']) }}"><span>Lhasa</span></a>
                            <a class="dropdown-item" href="{{ route('tours.index', ['destination' => 'nyingchi']) }}"><span>Nyingchi &amp; Yarlung Canyon</span></a>
                            <a class="dropdown-item" href="{{ route('tours.index', ['destination' => 'yamdrok-gyantse']) }}"><span>Yamdrok Lake &amp; Gyantse</span></a>
                            <a class="dropdown-item" href="{{ route('tours.index', ['destination' => 'namtso-lake']) }}"><span>Namtso Lake</span></a>
                            <a class="dropdown-item" href="{{ route('tours.index', ['destination' => 'everest-shigatse']) }}"><span>Everest Base Camp &amp; Shigatse</span></a>
                            <a class="dropdown-item" href="{{ route('tours.index', ['destination' => 'mount-kailash']) }}"><span>Mount Kailash &amp; Ngari</span></a>
                            <a class="dropdown-item" href="{{ route('tours.index') }}"><span>All Private Tours</span></a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('themes.index') }}">Trip Themes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('destinations.index') }}">Destinations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tours.index') }}">Tibet Tours</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tours.overland') }}">Overland</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('home') }}#testimonials" id="navbarDropdownTestimonial" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Testimonial
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownTestimonial">
                            <a class="dropdown-item" href="{{ route('home') }}#testimonials"><span>Traveler Stories</span></a>
                            <a class="dropdown-item" href="{{ route('home') }}#testimonials"><span>Trustpilot Reviews</span></a>
                            <a class="dropdown-item" href="{{ route('home') }}#testimonials"><span>Tripadvisor Reviews</span></a>
                            <a class="dropdown-item" href="{{ route('home') }}#testimonials"><span>Google Reviews</span></a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>
