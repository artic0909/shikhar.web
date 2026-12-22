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
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('tours.index') }}" id="navbarDropdownPrivateTours" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Private Tours
                        </a>
                        <div class="dropdown-menu dropdown-menu-right tt-mega-dropdown" aria-labelledby="navbarDropdownPrivateTours">
                            <div class="tt-mega-grid">
                                <a class="dropdown-item" href="{{ route('tours.index') }}"><span>Top 5 Tibet Tours</span></a>
                                <a class="dropdown-item" href="{{ route('tours.index', ['destination' => 'everest-shigatse']) }}"><span>Mt.Everest Adventures</span></a>
                                <a class="dropdown-item" href="{{ route('themes.show', 'culture-and-heritage') }}"><span>Cultural &amp; Spiritual Tour</span></a>
                                <a class="dropdown-item" href="{{ route('tours.kailash') }}"><span>Tibet Mt.Kailash Tours</span></a>
                                <a class="dropdown-item" href="{{ route('themes.show', 'tibet-train-tour') }}"><span>China Tibet Train Tours</span></a>
                                <a class="dropdown-item" href="{{ route('themes.show', 'trekking-and-hiking') }}"><span>Tibet Trekking Adventures</span></a>
                                <a class="dropdown-item" href="{{ route('tours.overland') }}"><span>Overland Journeys</span></a>
                                <a class="dropdown-item" href="{{ route('themes.show', 'cycling-trips') }}"><span>Motorbike And Mountain Bike Tours</span></a>
                                <a class="dropdown-item" href="{{ route('tours.index', ['days' => '1-4']) }}"><span>Tibet Day Tours</span></a>
                                <a class="dropdown-item" href="{{ route('themes.show', 'fairs-and-festivals') }}"><span>Tibet Winter Tour</span></a>
                                <a class="dropdown-item" href="{{ route('contact') }}"><span>Customise A Tour</span></a>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('tours.index') }}" id="navbarDropdownGroupTours" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Group Tours
                        </a>
                        <div class="dropdown-menu dropdown-menu-right tt-mega-dropdown" aria-labelledby="navbarDropdownGroupTours">
                            <div class="tt-mega-grid">
                                <a class="dropdown-item" href="{{ route('tours.show', 'lhasa-easy-hikes') }}"><span>4 Days Tibet Lhasa Tour Package</span></a>
                                <a class="dropdown-item" href="{{ route('themes.show', 'culture-and-heritage') }}"><span>6 Days Tibet Culture Tour</span></a>
                                <a class="dropdown-item" href="{{ route('tours.overland') }}"><span>7 Days Lhasa To Kathmandu Overland Tour</span></a>
                                <a class="dropdown-item" href="{{ route('tours.show', 'everest-base-camp-shigatse-loop') }}"><span>8 Days Tibet Everest Base Camp Group Tour</span></a>
                                <a class="dropdown-item" href="{{ route('tours.show', 'mount-kailash-kora-pilgrimage-trek') }}"><span>12 Days Mount Kailash And Nepal Border Tour</span></a>
                                <a class="dropdown-item" href="{{ route('tours.kailash') }}"><span>15 Days Kailash Mansarovar Tour</span></a>
                            </div>
                        </div>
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
