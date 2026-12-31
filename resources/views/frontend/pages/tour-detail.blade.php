@extends('frontend.layouts.app')

@section('title', $tour['title'] . ' | Tibet Trekking Tour')

@push('styles')
<style>
    .tt-detail-swiper {
        position: relative;
        width: 100%;
        border-radius: 8px;
        overflow: hidden;
    }
    .tt-detail-swiper .swiper-slide img {
        width: 100%;
        height: 380px;
        object-fit: cover;
        display: block;
    }
    .tt-detail-swiper .swiper-button-prev,
    .tt-detail-swiper .swiper-button-next {
        background: transparent;
        border: none;
        color: #fbbf24;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.7);
    }
    .tt-detail-swiper .swiper-button-prev::after,
    .tt-detail-swiper .swiper-button-next::after {
        font-size: 24px;
        font-weight: 700;
    }
    .tt-detail-swiper .swiper-pagination-bullet {
        background: #ffffff;
        opacity: 0.65;
    }
    .tt-detail-swiper .swiper-pagination-bullet-active {
        background: #eab308;
        opacity: 1;
    }
    @media (max-width: 575.98px) {
        .tt-detail-swiper .swiper-slide img {
            height: 240px;
        }
    }
</style>
@endpush

@section('content')
    <div class="bradcum">
        <div class="container">
            <div class="row">
                <ul id="breadcrumbs-one">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('tours.index') }}">Tibet Tours</a></li>
                    <li><a href="#" class="current">{{ $tour['short_title'] }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="staicblk">
        <div class="container">
            <div class="frmblkleft">
                <h1>{{ $tour['title'] }}</h1>
                <p><em>{{ $tour['tagline'] }}</em></p>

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

                <div class="mb-4">
                    <div class="swiper tt-detail-swiper">
                        <div class="swiper-wrapper">
                            @foreach($gallery as $slideImg)
                                <div class="swiper-slide">
                                    <img src="{{ $slideImg }}" alt="{{ $tour['title'] }}" />
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                </div>

                <h2>Tour Overview</h2>
                <div class="mb-3">{!! $tour['overview'] !!}</div>

                <h2>Quick Facts</h2>
                <table class="table table-bordered table-striped mb-4">
                    <tbody>
                        <tr>
                            <th style="width: 32%;">Tour code</th>
                            <td>{{ $tour['code'] }}</td>
                        </tr>
                        <tr>
                            <th>Tour duration</th>
                            <td>{{ $tour['duration'] }}</td>
                        </tr>
                        <tr>
                            <th>Route</th>
                            <td>{{ $tour['route'] }}</td>
                        </tr>
                        <tr>
                            <th>Theme</th>
                            <td>{{ $tour['theme'] }}</td>
                        </tr>
                        <tr>
                            <th>Best for</th>
                            <td>{{ $tour['best_for'] }}</td>
                        </tr>
                        <tr>
                            <th>Highlights</th>
                            <td>{{ $tour['highlights'] }}</td>
                        </tr>
                        <tr>
                            <th>Travel notice</th>
                            <td>{{ $tour['travel_notice'] }}</td>
                        </tr>
                    </tbody>
                </table>

                <h2>Daily Itinerary</h2>
                @foreach($tour['itinerary'] as $day)
                    <div class="mb-3 pb-2" style="border-bottom: 1px solid #e2e8f0;">
                        <p class="mb-1"><strong>{{ $day['day'] }}</strong></p>
                        <div class="mb-1">{!! $day['desc'] !!}</div>
                        <p class="small text-muted mb-0">
                            <strong>Accommodation:</strong> {{ $day['accommodation'] }} &nbsp;|&nbsp; <strong>Meals:</strong> {{ $day['meals'] }}
                        </p>
                    </div>
                @endforeach

                <h2 class="mt-4">What&rsquo;s Included</h2>
                <ul>
                    @foreach($included as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

                <h2>What&rsquo;s Excluded</h2>
                <ul>
                    @foreach($excluded as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

                <h2>Important Remarks</h2>
                <ul>
                    @foreach($remarks as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="frmblkright">
                <div class="shi-backleft">
                    <div class="shileft-head">Tour Summary</div>
                    <ul class="shi-destilist">
                        <li><i class="fa fa-tag"></i> <strong>Code:</strong> {{ $tour['code'] }}</li>
                        <li><i class="fa fa-clock-o"></i> <strong>Duration:</strong> {{ $tour['duration'] }}</li>
                        <li><i class="fa fa-compass"></i> <strong>Theme:</strong> {{ $tour['theme'] }}</li>
                        <li><i class="fa fa-file-text-o"></i> <strong>Permit:</strong> {{ $tour['travel_notice'] ?: 'Tibet Travel Permit Required' }}</li>
                    </ul>
                    @php
                        $monthNames = ['4' => 'April', '5' => 'May', '6' => 'June', '7' => 'July', '8' => 'August', '9' => 'September', '10' => 'October'];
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

                        $detailSource = !empty($searchParts) ? 'search' : 'tour_detail';
                        $detailOrigin = !empty($searchParts)
                            ? 'Search (' . implode(' | ', $searchParts) . ') — ' . ($tour['code'] ?? '') . ' ' . ($tour['short_title'] ?? '')
                            : 'Tour Detail: ' . ($tour['code'] ?? '') . ' — ' . ($tour['short_title'] ?? '');
                        $detailContactParams = ['tour' => $tour['slug'], 'source' => $detailSource, 'origin' => $detailOrigin];
                        if (request()->filled('month')) $detailContactParams['month'] = request('month');
                    @endphp
                    <div class="mt-3 text-center">
                        <a href="{{ route('contact', $detailContactParams) }}" class="shi-btn btncol d-inline-block">Enquire Now</a>
                    </div>
                </div>

                <div class="shi-backleft">
                    <div class="shileft-head">Ask Our Experts</div>
                    <ul class="shi-destilist">
                        <li><i class="fa fa-phone-square fa-lg"></i> <a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['contact_phone'] ?? '+97715550198') }}">{{ $siteSettings['contact_phone'] ?? '+977 1 555 0198' }}</a></li>
                        <li><i class="fa fa-whatsapp fa-lg"></i> <a href="{{ $whatsappHref ?? route('contact') }}" @if(isset($whatsappHref) && str_starts_with($whatsappHref, 'http')) target="_blank" rel="noopener" @endif>WhatsApp Helpdesk</a></li>
                        <li><i class="fa fa-envelope fa-lg"></i> <a href="mailto:{{ $siteSettings['contact_email'] ?? 'info@tibettrekkingtour.com' }}">{{ $siteSettings['contact_email'] ?? 'info@tibettrekkingtour.com' }}</a></li>
                    </ul>
                </div>

                <div class="shi-backleft">
                    <div class="shileft-head">More Tibet Tours</div>
                    <ul class="shi-destilist">
                        @foreach($otherTours as $other)
                            <li>
                                <i class="fa fa-angle-double-right" aria-hidden="true"></i>
                                <a href="{{ route('tours.show', $other['slug']) }}">{{ $other['code'] }}: {{ $other['short_title'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    if (document.querySelector('.tt-detail-swiper')) {
        new Swiper('.tt-detail-swiper', {
            loop: true,
            speed: 700,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false
            },
            pagination: {
                el: '.tt-detail-swiper .swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.tt-detail-swiper .swiper-button-next',
                prevEl: '.tt-detail-swiper .swiper-button-prev'
            }
        });
    }
</script>
@endpush
