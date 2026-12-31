@extends('frontend.layouts.app')

@section('title', $pageTitle . ' | Tibet Trekking Tour')

@push('styles')
<style>
    .tt-card-swiper {
        width: 100%;
        height: 220px;
        overflow: hidden;
    }
    .tt-card-swiper .swiper-slide img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        display: block;
    }
</style>
@endpush

@section('content')
    <div class="bradcum">
        <div class="container">
            <div class="row">
                <ul id="breadcrumbs-one">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ $breadcrumbParent['url'] ?? route('destinations.index') }}">{{ $breadcrumbParent['label'] ?? 'Destinations' }}</a></li>
                    <li><a href="#" class="current">{{ $pageTitle }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="shi-searchbg sec-slide-effect">
        <div class="container">
            <form name="formnewsearch" method="GET" action="{{ route('tours.index') }}">
                <ul class="shi-serblk">
                    <li class="shi-seahead">Find a Tour</li>
                    <li>
                        <select class="form-control" name="theme" id="theme_id">
                            <option value="">Select Theme</option>
                            @foreach($themes as $theme)
                                <option value="{{ $theme['slug'] }}" @selected(request('theme') === $theme['slug'])>{{ $theme['title'] }}</option>
                            @endforeach
                        </select>
                    </li>
                    <li>
                        <select class="form-control" name="destination" id="page_id">
                            <option value="">Select Destination</option>
                            @foreach($destinations as $dest)
                                <option value="{{ $dest['slug'] }}" @selected(request('destination') === $dest['slug'])>{{ $dest['title'] }}</option>
                            @endforeach
                        </select>
                    </li>
                    <li>
                        <select class="form-control" id="days" name="days">
                            <option value="">Select Days / Nights</option>
                            <option value="1-4" @selected(request('days') === '1-4')>Upto 4 Days Packages</option>
                            <option value="5-7" @selected(request('days') === '5-7')>5&ndash;7 Days Packages</option>
                            <option value="8-15" @selected(request('days') === '8-15')>8&ndash;15 Days Packages</option>
                        </select>
                    </li>
                    <li>
                        <input type="month" class="form-control" name="month" id="destination_of_month_id" min="{{ now()->format('Y-m') }}" value="{{ preg_match('/^\d{4}-\d{2}$/', (string) request('month')) ? request('month') : '' }}" title="Select Travel Month & Year" style="min-width: 165px;">
                    </li>
                    <li>
                        <input type="submit" value="Submit" class="shi-btn">
                    </li>
                </ul>
            </form>
        </div>
    </div>

    <div class="backimg">
        <div class="overley">
            <div class="bgt">
                <h1>{{ $pageTitle }}</h1>
                <p>{!! strip_tags((string) $pageIntro, '<strong><em><b><i><u><br><span>') !!}</p>
                <p class="moretext">
                    @if(!empty($pageMoreIntro))
                        {!! $pageMoreIntro !!}
                    @else
                        Most routes are paced with gradual altitude gain and full local support. Our Lhasa-based guides arrange the required Tibet Travel Permits, private vehicle, accommodation and experienced crews along the route. Best travel season runs from April to October.
                    @endif
                </p>
                <a class="moreless-button" href="#">Read more</a>
            </div>
        </div>
    </div>

    <div class="shi-maincontent">
        <div class="container">
            <div class="shi-mainblk">
                <div class="shi-bleft">
                    <div class="shi-backleft">
                        <div class="shileft-head">Ask our Experts</div>
                        <ul class="shi-destilist">
                            <li><i class="fa fa-phone-square fa-lg"></i><a href="tel:+97715550198">+977 1 555 0198</a></li>
                            <li><i class="fa fa-whatsapp fa-lg"></i><a href="{{ route('contact') }}">WhatsApp</a></li>
                            <li><i class="fa fa-envelope fa-lg"></i><a href="mailto:info@tibettrekkingtour.com">E-mail Us</a></li>
                        </ul>
                    </div>

                    <div class="shi-backleft">
                        <div class="shileft-head">Popular Trip Themes</div>
                        <ul class="shi-destilist">
                            @foreach($themes as $theme)
                                <li>
                                    <i class="fa fa-angle-double-right" aria-hidden="true"></i>
                                    <a href="{{ route('themes.show', $theme['slug']) }}">{{ $theme['title'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="shi-backleft">
                        <div class="shileft-head">Top Tibet Destinations</div>
                        <ul class="shi-destilist">
                            @foreach($destinations as $dest)
                                <li>
                                    <i class="fa fa-angle-double-right" aria-hidden="true"></i>
                                    <a href="{{ route('tours.index', ['destination' => $dest['slug']]) }}">{{ $dest['title'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="shi-backleft">
                        <div class="shileft-head">Why book with us ?</div>
                        <ul class="shi-destilist">
                            <li><i class="fa fa-check-square fa-lg"></i> Direct Local Lhasa Operator</li>
                            <li><i class="fa fa-check-square fa-lg"></i> Licensed Native Tibetan Guides</li>
                            <li><i class="fa fa-check-square fa-lg"></i> Transparent Pricing, No Middlemen</li>
                            <li><i class="fa fa-check-square fa-lg"></i> In-House Tibet &amp; Border Permits</li>
                            <li><i class="fa fa-check-square fa-lg"></i> Gradual Acclimatisation Routes</li>
                            <li><i class="fa fa-check-square fa-lg"></i> Medical Oxygen &amp; Pulse Oximeters</li>
                            <li><i class="fa fa-check-square fa-lg"></i> 24-Hour Local Emergency Support</li>
                        </ul>
                    </div>
                </div>

                <div class="shi-bright">
                    <h2>List of {{ $pageTitle }}</h2>

                    @include('frontend.includes.pagination', ['paginator' => $paginator])

                    <div class="total-number-box">
                        <h2 class="total-number">
                            @if($paginator->total() > 0)
                                Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} Tibet Tour Packages
                            @else
                                No Tibet Tour Packages matched your filter.
                            @endif
                        </h2>
                    </div>

                    @forelse($paginator as $tour)
                        @php
                            $primaryImg = str_starts_with($tour['image'], 'http') ? $tour['image'] : asset($tour['image']);
                            $fallbackPool = [
                                asset('img/Potala.webp'),
                                asset('img/Yamdorklake.webp'),
                                asset('img/Namtsolake.webp'),
                                asset('img/Nyingchi.webp'),
                                asset('img/hero2.webp'),
                                asset('img/hero3.webp'),
                            ];
                            $gallery = collect($tour['gallery'] ?? [])
                                ->map(fn ($img) => str_starts_with($img, 'http') ? $img : asset($img))
                                ->prepend($primaryImg)
                                ->merge($fallbackPool)
                                ->unique()
                                ->take(3)
                                ->values();
                        @endphp
                        @php
                            $searchParams = array_filter([
                                'theme' => request('theme'),
                                'destination' => request('destination'),
                                'days' => request('days'),
                                'month' => request('month'),
                            ]);
                            $detailUrl = route('tours.show', $tour['slug']) . ($searchParams ? '?' . http_build_query($searchParams) : '');
                        @endphp
                        <div class="shi-showblk">
                            <div class="imgblk">
                                <div class="swiper tt-card-swiper">
                                    <div class="swiper-wrapper">
                                        @foreach($gallery as $slideImg)
                                            <div class="swiper-slide">
                                                <a href="{{ $detailUrl }}">
                                                    <img alt="{{ $tour['short_title'] }}" src="{{ $slideImg }}">
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="dayshow">Duration: <span>{{ $tour['duration'] }} <i class="fa fa-sun-o" aria-hidden="true"></i></span></div>
                                <div class="prics">Tour Code: <span>{{ $tour['code'] }}</span></div>
                            </div>

                            <div class="contentblk">
                                <h3 class="shi-shead">
                                    <a href="{{ $detailUrl }}">{{ $tour['title'] }}</a>
                                </h3>
                                <span class="divlin1"></span>
                                <span class="divlin2"></span>

                                <div class="shi-stxt"><span>Best For :</span> {{ $tour['best_for'] }}</div>
                                <div class="shi-stxt"><span>Holidays Theme :</span> {{ $tour['theme'] }}</div>
                                <div class="shi-stxt"><span>Highlights :</span> {{ $tour['highlights'] }}</div>
                                <div class="shi-stxt"><span>Places Covered:</span> {{ $tour['route'] }}</div>

                                @php
                                    $monthNames = ['4' => 'April', '5' => 'May', '6' => 'June', '7' => 'July', '8' => 'August', '9' => 'September', '10' => 'October'];
                                    $isFromSearch = request()->has('searchbtn') || request()->filled('days') || request()->filled('month') || (request()->filled('theme') && request()->filled('destination'));
                                    $searchParts = [];
                                    if (request()->filled('theme')) $searchParts[] = 'Theme: ' . ucwords(str_replace('-', ' ', (string) request('theme')));
                                    if (request()->filled('destination')) $searchParts[] = 'Destination: ' . ucwords(str_replace('-', ' ', (string) request('destination')));
                                    if (request()->filled('days')) $searchParts[] = 'Days: ' . request('days');
                                    if (request()->filled('month')) {
                                        $rawM = (string) request('month');
                                        $fmtM = preg_match('/^\d{4}-\d{2}$/', $rawM)
                                            ? \Carbon\Carbon::createFromFormat('Y-m', $rawM)->format('F Y')
                                            : ($monthNames[$rawM] ?? $rawM);
                                        $searchParts[] = 'Month: ' . $fmtM;
                                    }

                                    $enqSource = $isFromSearch
                                        ? 'search'
                                        : (request()->filled('destination') ? 'destination' : (request()->routeIs('themes.show') || request()->filled('theme') ? 'trip_theme' : 'tibet_tour'));
                                    $enqOrigin = $isFromSearch && !empty($searchParts)
                                        ? 'Search (' . implode(' | ', $searchParts) . ')'
                                        : (request()->filled('destination')
                                            ? 'Destination: ' . ucwords(str_replace('-', ' ', (string) request('destination')))
                                            : ($enqSource === 'trip_theme' ? 'Trip Theme: ' . ($tour['theme'] ?? $pageTitle) : $pageTitle));
                                    $contactParams = ['tour' => $tour['slug'], 'source' => $enqSource, 'origin' => $enqOrigin];
                                    if (request()->filled('month')) $contactParams['month'] = request('month');
                                @endphp
                                <ul class="btnall">
                                    <li><a href="{{ route('contact', $contactParams) }}">Book Now</a></li>
                                    <li><a href="{{ $detailUrl }}">View Itinerary</a></li>
                                    <li><a href="{{ route('contact', $contactParams) }}">Send E-mail <span class="hideb">Enquiry</span></a></li>
                                </ul>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 bg-light border rounded text-center mb-4">
                            <p class="mb-3">No packages matched your selected filters.</p>
                            <a href="{{ route('tours.index') }}" class="shi-btn btncol d-inline-block">Show All Tibet Tours</a>
                        </div>
                    @endforelse

                    @include('frontend.includes.pagination', ['paginator' => $paginator])
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $('.moreless-button').on('click', function(e) {
            e.preventDefault();
            $('.moretext').slideToggle();
            $(this).text($(this).text() === 'Read more' ? 'Read less' : 'Read more');
        });

        document.querySelectorAll('.tt-card-swiper').forEach(function (el) {
            new Swiper(el, {
                loop: true,
                speed: 700,
                autoplay: {
                    delay: 2500,
                    disableOnInteraction: false
                }
            });
        });
    </script>
@endpush
