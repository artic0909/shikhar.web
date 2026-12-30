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
                                @foreach($navPrivateCollections ?? [] as $col)
                                    <a class="dropdown-item" href="{{ route('private-tours.show', $col->slug) }}"><span>{{ $col->title }}</span></a>
                                @endforeach
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('group-tours.show') }}" id="navbarDropdownGroupTours" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Group Tours
                        </a>
                        <div class="dropdown-menu dropdown-menu-right tt-mega-dropdown" aria-labelledby="navbarDropdownGroupTours">
                            <div class="tt-mega-grid">
                                @foreach($navGroupCollections ?? [] as $col)
                                    <a class="dropdown-item" href="{{ route('group-tours.show', $col->slug) }}"><span>{{ $col->title }}</span></a>
                                @endforeach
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
