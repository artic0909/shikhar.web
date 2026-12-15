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
                        <a class="nav-link dropdown-toggle" href="{{ route('about') }}" id="navbarDropdownAbout" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            About Us
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownAbout">
                            <a class="dropdown-item" href="{{ route('about.our-story') }}"><span>Our Story</span></a>
                            <a class="dropdown-item" href="{{ route('about.why-travel-with-us') }}"><span>Why Travel With Us</span></a>
                            <a class="dropdown-item" href="{{ route('about.tibet-permit-guide') }}"><span>Tibet Permit Guide</span></a>
                            <a class="dropdown-item" href="{{ route('about.altitude-safety') }}"><span>Altitude &amp; Safety</span></a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('themes.index') }}" id="navbarDropdownThemes" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Trip Themes
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownThemes">
                            <a class="dropdown-item" href="{{ route('themes.index') }}"><span>All Trip Themes (Holidays By Ideas)</span></a>
                            <a class="dropdown-item" href="{{ route('themes.show', 'culture-and-heritage') }}"><span>Culture &amp; Heritage</span></a>
                            <a class="dropdown-item" href="{{ route('themes.show', 'trekking-and-hiking') }}"><span>Trekking and Hiking</span></a>
                            <a class="dropdown-item" href="{{ route('themes.show', 'tibet-train-tour') }}"><span>Tibet Train Tour</span></a>
                            <a class="dropdown-item" href="{{ route('themes.show', 'china-national-highway-318') }}"><span>China National Highway 318</span></a>
                            <a class="dropdown-item" href="{{ route('themes.show', 'religious-spiritual-tours') }}"><span>Religious : Spiritual Tours</span></a>
                            <a class="dropdown-item" href="{{ route('themes.show', 'fairs-and-festivals') }}"><span>Fairs &amp; Festivals</span></a>
                            <a class="dropdown-item" href="{{ route('themes.show', 'photography-tours') }}"><span>Photography Tours</span></a>
                            <a class="dropdown-item" href="{{ route('themes.show', 'cycling-trips') }}"><span>Cycling Trips</span></a>
                            <a class="dropdown-item" href="{{ route('themes.show', 'honeymoon-tour-special') }}"><span>Honeymoon Tour Special</span></a>
                            <a class="dropdown-item" href="{{ route('themes.show', 'packages-for-nri') }}"><span>Packages for NRI</span></a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('destinations.index') }}">Destinations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tours.index') }}">Tibet Tours</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('tours.kailash') }}" id="navbarDropdownKailash" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Kailash Yatra
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownKailash">
                            <a class="dropdown-item" href="{{ route('tours.show', 'mount-kailash-kora-pilgrimage-trek') }}"><span>Mount Kailash Kora (T-007)</span></a>
                            <a class="dropdown-item" href="{{ route('tours.kailash') }}"><span>All Kailash Routes</span></a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('tours.special') }}" id="navbarDropdownSpecial" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Special Tours
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownSpecial">
                            <a class="dropdown-item" href="{{ route('tours.show', 'yamdrok-lake-circuit-walk') }}"><span>Yamdrok Lake Circuit (T-003)</span></a>
                            <a class="dropdown-item" href="{{ route('tours.show', 'namtso-lake-trek') }}"><span>Namtso Lake Trek (T-004)</span></a>
                            <a class="dropdown-item" href="{{ route('tours.show', 'yarlung-tsangpo-canyon-hike') }}"><span>Yarlung Tsangpo Canyon (T-008)</span></a>
                            <a class="dropdown-item" href="{{ route('tours.special') }}"><span>All Special Tours</span></a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('tours.trekking') }}" id="navbarDropdownTrekking" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Trekking
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownTrekking">
                            <a class="dropdown-item" href="{{ route('tours.show', 'lhasa-easy-hikes') }}"><span>Lhasa Easy Hikes (T-001)</span></a>
                            <a class="dropdown-item" href="{{ route('tours.show', 'ganden-to-samye-valley-trek') }}"><span>Ganden to Samye Trek (T-006)</span></a>
                            <a class="dropdown-item" href="{{ route('tours.show', 'everest-base-camp-shigatse-loop') }}"><span>Everest Base Camp (T-005)</span></a>
                            <a class="dropdown-item" href="{{ route('tours.show', 'grand-tibet-trekking-circuit') }}"><span>Grand Tibet Circuit (T-009)</span></a>
                            <a class="dropdown-item" href="{{ route('tours.trekking') }}"><span>All Trekking Routes</span></a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('tours.overland') }}">Overland</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('brochures.index') }}" id="navbarDropdownBrochures" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Brochures
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownBrochures">
                            <a class="dropdown-item" href="{{ route('brochures.index') }}"><span>Tibet Travel Guide</span></a>
                            <a class="dropdown-item" href="{{ route('about.tibet-permit-guide') }}"><span>Permit Preparation</span></a>
                            <a class="dropdown-item" href="{{ route('about.altitude-safety') }}"><span>Altitude &amp; Safety Checklist</span></a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>
