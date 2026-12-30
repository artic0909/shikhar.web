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
                        <a class="nav-link" href="{{ route('tours.index') }}">Tibet Tours</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('private-tours.show') }}" id="navbarDropdownPrivateTours" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Private Tours
                        </a>
                        <div class="dropdown-menu dropdown-menu-right tt-mega-dropdown" aria-labelledby="navbarDropdownPrivateTours">
                            <div class="tt-mega-grid">
                                @if(isset($navPrivateCollections) && $navPrivateCollections->isNotEmpty())
                                    @foreach($navPrivateCollections as $col)
                                        <a class="dropdown-item" href="{{ route('private-tours.show', $col->slug) }}"><span>{{ $col->title }}</span></a>
                                    @endforeach
                                @else
                                    <a class="dropdown-item" href="{{ route('private-tours.show', 'top-5-tibet-tours') }}"><span>Top 5 Tibet Tours</span></a>
                                    <a class="dropdown-item" href="{{ route('private-tours.show', 'mt-everest-adventures') }}"><span>Mt.Everest Adventures</span></a>
                                    <a class="dropdown-item" href="{{ route('private-tours.show', 'cultural-and-spiritual-tour') }}"><span>Cultural &amp; Spiritual Tour</span></a>
                                    <a class="dropdown-item" href="{{ route('private-tours.show', 'tibet-mt-kailash-tours') }}"><span>Tibet Mt.Kailash Tours</span></a>
                                    <a class="dropdown-item" href="{{ route('private-tours.show', 'china-tibet-train-tours') }}"><span>China Tibet Train Tours</span></a>
                                    <a class="dropdown-item" href="{{ route('private-tours.show', 'tibet-trekking-adventures') }}"><span>Tibet Trekking Adventures</span></a>
                                    <a class="dropdown-item" href="{{ route('private-tours.show', 'overland-journeys') }}"><span>Overland Journeys</span></a>
                                    <a class="dropdown-item" href="{{ route('private-tours.show', 'motorbike-and-mountain-bike-tours') }}"><span>Motorbike And Mountain Bike Tours</span></a>
                                    <a class="dropdown-item" href="{{ route('private-tours.show', 'tibet-day-tours') }}"><span>Tibet Day Tours</span></a>
                                    <a class="dropdown-item" href="{{ route('private-tours.show', 'tibet-winter-tour') }}"><span>Tibet Winter Tour</span></a>
                                    <a class="dropdown-item" href="{{ route('private-tours.show', 'customise-a-tour') }}"><span>Customise A Tour</span></a>
                                @endif
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('group-tours.show') }}" id="navbarDropdownGroupTours" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Group Tours
                        </a>
                        <div class="dropdown-menu dropdown-menu-right tt-mega-dropdown" aria-labelledby="navbarDropdownGroupTours">
                            <div class="tt-mega-grid">
                                @if(isset($navGroupCollections) && $navGroupCollections->isNotEmpty())
                                    @foreach($navGroupCollections as $col)
                                        <a class="dropdown-item" href="{{ route('group-tours.show', $col->slug) }}"><span>{{ $col->title }}</span></a>
                                    @endforeach
                                @else
                                    <a class="dropdown-item" href="{{ route('group-tours.show', '4-days-tibet-lhasa-tour-package') }}"><span>4 Days Tibet Lhasa Tour Package</span></a>
                                    <a class="dropdown-item" href="{{ route('group-tours.show', '6-days-tibet-culture-tour') }}"><span>6 Days Tibet Culture Tour</span></a>
                                    <a class="dropdown-item" href="{{ route('group-tours.show', '7-days-lhasa-to-kathmandu-overland-tour') }}"><span>7 Days Lhasa To Kathmandu Overland Tour</span></a>
                                    <a class="dropdown-item" href="{{ route('group-tours.show', '8-days-tibet-everest-base-camp-group-tour') }}"><span>8 Days Tibet Everest Base Camp Group Tour</span></a>
                                    <a class="dropdown-item" href="{{ route('group-tours.show', '12-days-mount-kailash-and-nepal-border-tour') }}"><span>12 Days Mount Kailash And Nepal Border Tour</span></a>
                                    <a class="dropdown-item" href="{{ route('group-tours.show', '15-days-kailash-mansarovar-tour') }}"><span>15 Days Kailash Mansarovar Tour</span></a>
                                @endif
                            </div>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('themes.index') }}">Trip Themes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('destinations.index') }}">Destinations</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('testimonials.show') }}" id="navbarDropdownTestimonial" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Testimonial
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownTestimonial">
                            <a class="dropdown-item" href="{{ route('testimonials.show', 'client-feedback') }}"><span>Client Feedback</span></a>
                            <a class="dropdown-item" href="{{ route('testimonials.show', 'video-feedback') }}"><span>Video Feedback</span></a>
                            <a class="dropdown-item" href="{{ route('testimonials.show', 'travel-stories') }}"><span>Travel Stories</span></a>
                            <a class="dropdown-item" href="{{ route('testimonials.show', 'tripadvisor-review') }}"><span>Tripadvisor Review</span></a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>
