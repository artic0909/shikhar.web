@include('frontend.includes.partners')

<div class="shi-bacbg">
    <img src="{{ asset('footerbg2.png') }}" alt="Tibet Skyline" class="tt-footer-skyline" />
</div>

<div class="shi-btmstrip">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 col-lg-3 mb-4 mb-lg-0">
                <img src="{{ asset('logo.png') }}" alt="Tibet Trekking Tour Logo" class="footer-logo" />
                <div class="font-weight-bold mb-2" style="color: #1e293b; font-size: 15px;">{{ $siteSettings['site_name'] ?? 'Tibet Trekking Tour' }}</div>
                <p class="small mb-3" style="color: #334155; line-height: 1.55;">
                    Authorized Tibet &amp; Himalayan expedition specialists crafting Lhasa cultural journeys, Kailash pilgrimages, and Everest Base Camp overland crossings.
                </p>
                <div class="tt-footer-social d-flex" style="gap: 8px;">
                    <a href="{{ $siteSettings['facebook_url'] ?? '#' }}"><i class="fa fa-facebook"></i></a>
                    <a href="{{ $siteSettings['instagram_url'] ?? '#' }}"><i class="fa fa-instagram"></i></a>
                    <a href="{{ $siteSettings['youtube_url'] ?? '#' }}"><i class="fa fa-youtube-play"></i></a>
                    <a href="{{ $whatsappHref ?? '#' }}"><i class="fa fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-6 mb-4 mb-lg-0">
                <div class="row">
                    <div class="col-6 col-sm-4 mb-3 mb-sm-0">
                        <div class="shi-ftrhead">Tibet Regions</div>
                        <ul class="shi-ftrlist">
                            @foreach($footerDestinations ?? [] as $dest)
                                <li><a href="{{ route('tours.index', ['destination' => $dest->slug]) }}">&rsaquo; {{ $dest->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="col-6 col-sm-4 mb-3 mb-sm-0">
                        <div class="shi-ftrhead">Expeditions</div>
                        <ul class="shi-ftrlist">
                            @foreach($footerTours ?? [] as $fTour)
                                <li><a href="{{ route('tours.show', $fTour->slug) }}">&rsaquo; {{ $fTour->short_title ?: $fTour->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="col-12 col-sm-4">
                        <div class="shi-ftrhead">Travel Info</div>
                        <ul class="shi-ftrlist">
                            @foreach($footerPages ?? [] as $fPage)
                                @php
                                    $pageRoute = match ($fPage->slug) {
                                        'tibet-permit-guide' => route('about.tibet-permit-guide'),
                                        'altitude-safety' => route('about.altitude-safety'),
                                        'our-story' => route('about.our-story'),
                                        'why-travel-with-us' => route('about.why-travel-with-us'),
                                        'contact-us' => route('contact'),
                                        default => route('about'),
                                    };
                                @endphp
                                <li><a href="{{ $pageRoute }}">&rsaquo; {{ $fPage->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3">
                <div class="tt-footer-newsletter">
                    <span class="badge mb-2" style="background: #FAD216; color: #1e293b; font-weight: 700; font-size: 11px; letter-spacing: 0.06em; text-transform: uppercase;">Tibet Dispatch</span>
                    <h5 class="font-weight-bold mb-2" style="color: #1e293b; font-size: 17px;">Join Our Newsletter</h5>
                    <p class="small mb-3" style="color: #475569;">Get 2026&ndash;2027 Kailash departure dates, permit updates &amp; seasonal offers.</p>
                    @if(session('newsletter_success'))
                        <div class="alert alert-success py-1 px-2 small mb-2">{{ session('newsletter_success') }}</div>
                    @endif
                    <form method="POST" action="{{ route('newsletter.subscribe') }}">
                        @csrf
                        <div class="mb-2">
                            <input type="email" class="form-control" placeholder="Enter your email" name="email" required>
                        </div>
                        <button type="submit" class="btn btn-block font-weight-bold" style="background: #FAD216; border-color: #FAD216; color: #1e293b; border-radius: 8px;">
                            Subscribe Now <i class="fa fa-paper-plane ml-1"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="shi-copyback">
    <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center">
        <div>&copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'Tibet Trekking Tour' }}. All Rights Reserved.</div>
        <div class="small mt-1 mt-sm-0 font-weight-bold" style="color: #1e293b;">Lhasa &bull; Kathmandu &bull; Mount Kailash</div>
    </div>
</div>
