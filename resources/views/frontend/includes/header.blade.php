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
