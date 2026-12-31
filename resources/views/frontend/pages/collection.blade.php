@extends('frontend.layouts.app')

@section('title', $pageTitle . ' | Tibet Trekking Tour')

@section('content')
    <div class="bradcum">
        <div class="container">
            <div class="row">
                <ul id="breadcrumbs-one">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ $parentRoute }}">{{ $groupLabel }}</a></li>
                    <li><a href="#" class="current">{{ $pageTitle }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="tt-modern-hero">
        <div class="container">
            <span class="tt-modern-pill">{{ $groupLabel }}</span>
            <h1>{{ $pageTitle }}</h1>
            <p>{{ $pageIntro }}</p>

            <div class="tt-modern-tabs">
                @foreach($navItems as $item)
                    <a href="{{ route($routeName, $item['slug']) }}" class="tt-modern-tab {{ $activeSlug === $item['slug'] ? 'active' : '' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="tt-modern-section">
        <div class="container">
            @if($activeSlug === 'customise-a-tour')
                <div class="tt-modern-card mb-5">
                    <div class="row align-items-center">
                        <div class="col-12 col-lg-7 mb-4 mb-lg-0">
                            <span class="tt-badge-soft mb-2 d-inline-block">Tailor-Made Tibet Itinerary</span>
                            <h2 class="font-weight-bold text-dark mb-3">Customise Your Private Tibet Tour</h2>
                            <p class="text-muted mb-3" style="line-height: 1.7;">
                                Tell our Lhasa-based team your preferred travel dates, pace, hotel level, and must-see regions — Lhasa, Yamdrok Lake, Nyingchi, Shigatse, Everest Base Camp, or Mount Kailash. We handle all Tibet Travel Permits, private 4WD transport, and native Tibetan guides with transparent pricing.
                            </p>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="fa fa-check-circle text-warning mr-2"></i> Direct local Lhasa operator — zero middleman markup</li>
                                <li class="mb-2"><i class="fa fa-check-circle text-warning mr-2"></i> Flexible pacing for photography, monasteries, or trekking</li>
                                <li><i class="fa fa-check-circle text-warning mr-2"></i> Tibet Travel Permit &amp; Alien&rsquo;s Permit processed in-house</li>
                            </ul>
                        </div>
                        <div class="col-12 col-lg-5">
                            @if(session('enquiry_success'))
                                <div class="alert alert-success mb-2">{{ session('enquiry_success') }}</div>
                            @endif
                            <form method="POST" action="{{ route('enquiry.store') }}" class="p-4 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                @csrf
                                <input type="hidden" name="source" value="customise_tour" />
                                <input type="hidden" name="origin_detail" value="Private Tours: Customise A Tour" />
                                <h5 class="font-weight-bold text-dark mb-3">Request Custom Itinerary</h5>
                                <div class="mb-2"><input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control" placeholder="Full Name *" required></div>
                                <div class="mb-2"><input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email Address *" required></div>
                                <div class="mb-2"><input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="Phone / WhatsApp"></div>
                                <div class="mb-3"><textarea name="message" class="form-control" rows="3" placeholder="Tell us your preferred Tibet places, dates, group size & pace..." required>{{ old('message') }}</textarea></div>
                                <button type="submit" class="shi-btn btncol btn-block text-center">Send Custom Request</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4">
                <h2 class="font-weight-bold text-dark mb-2 mb-sm-0" style="font-size: 24px;">
                    {{ $pageTitle }} ({{ $paginator->total() }} {{ \Illuminate\Support\Str::plural('Package', $paginator->total()) }})
                </h2>
                @include('frontend.includes.pagination', ['paginator' => $paginator])
            </div>

            @php
                $collection = collect($paginator->items());
                $half = (int) ceil($collection->count() / 2);
                $rowOne = $collection->slice(0, max(1, $half))->values();
                $rowTwo = $collection->slice($half)->values();
                if ($rowTwo->isEmpty()) {
                    $rowTwo = $rowOne->reverse()->values();
                }
                while ($rowOne->count() > 0 && $rowOne->count() < 5) {
                    $rowOne = $rowOne->concat($rowOne)->values();
                }
                while ($rowTwo->count() > 0 && $rowTwo->count() < 5) {
                    $rowTwo = $rowTwo->concat($rowTwo)->values();
                }
            @endphp

            @if($collection->isNotEmpty())
                {{-- Row 1: Left to Right (4 visible, scroll 1 by 1) --}}
                <div class="swiper-container tt-collection-swiper tt-collection-swiper-ltr mb-4">
                    <div class="swiper-wrapper">
                        @foreach($rowOne as $tour)
                            <div class="swiper-slide">
                                <div class="tt-modern-card p-0 overflow-hidden h-100 w-100">
                                    <div class="position-relative">
                                        <a href="{{ route('tours.show', $tour['slug']) }}">
                                            <img src="{{ str_starts_with($tour['image'], 'http') ? $tour['image'] : asset($tour['image']) }}" alt="{{ $tour['short_title'] }}" class="w-100" style="height: 200px; object-fit: cover; display: block;" />
                                        </a>
                                        <span class="tt-card-duration">{{ $tour['duration'] }}</span>
                                        <span class="tt-card-code">{{ $tour['code'] }}</span>
                                    </div>
                                    <div class="p-3 d-flex flex-column flex-grow-1">
                                        <div class="small font-weight-bold text-uppercase mb-1" style="color: #b45309; letter-spacing: 0.04em;">
                                            {{ $tour['theme'] }}
                                        </div>
                                        <h4 class="font-weight-bold mb-2" style="font-size: 16px; line-height: 1.35;">
                                            <a href="{{ route('tours.show', $tour['slug']) }}" class="text-dark text-decoration-none">{{ $tour['title'] }}</a>
                                        </h4>
                                        <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.5;">
                                            <strong>Route:</strong> {{ $tour['route'] }}
                                        </p>
                                        @php
                                            $colSource = $routeName === 'private-tours.show' ? 'private_tour' : 'group_tour';
                                            $colOrigin = $groupLabel . ': ' . $pageTitle;
                                        @endphp
                                        <div class="d-flex pt-2 border-top" style="gap: 8px;">
                                            <a href="{{ route('tours.show', $tour['slug']) }}" class="shi-btn btncol flex-fill text-center" style="padding: 7px 10px; font-size: 12px;">View Itinerary</a>
                                            <a href="{{ route('contact', ['tour' => $tour['slug'], 'source' => $colSource, 'origin' => $colOrigin]) }}" class="shi-btn flex-fill text-center" style="padding: 7px 10px; font-size: 12px;">Book Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Row 2: Right to Left (4 visible, scroll 1 by 1) --}}
                <div class="swiper-container tt-collection-swiper tt-collection-swiper-rtl mb-4">
                    <div class="swiper-wrapper">
                        @foreach($rowTwo as $tour)
                            <div class="swiper-slide">
                                <div class="tt-modern-card p-0 overflow-hidden h-100 w-100">
                                    <div class="position-relative">
                                        <a href="{{ route('tours.show', $tour['slug']) }}">
                                            <img src="{{ str_starts_with($tour['image'], 'http') ? $tour['image'] : asset($tour['image']) }}" alt="{{ $tour['short_title'] }}" class="w-100" style="height: 200px; object-fit: cover; display: block;" />
                                        </a>
                                        <span class="tt-card-duration">{{ $tour['duration'] }}</span>
                                        <span class="tt-card-code">{{ $tour['code'] }}</span>
                                    </div>
                                    <div class="p-3 d-flex flex-column flex-grow-1">
                                        <div class="small font-weight-bold text-uppercase mb-1" style="color: #b45309; letter-spacing: 0.04em;">
                                            {{ $tour['theme'] }}
                                        </div>
                                        <h4 class="font-weight-bold mb-2" style="font-size: 16px; line-height: 1.35;">
                                            <a href="{{ route('tours.show', $tour['slug']) }}" class="text-dark text-decoration-none">{{ $tour['title'] }}</a>
                                        </h4>
                                        <p class="small text-muted mb-3 flex-grow-1" style="line-height: 1.5;">
                                            <strong>Route:</strong> {{ $tour['route'] }}
                                        </p>
                                        @php
                                            $colSource = $routeName === 'private-tours.show' ? 'private_tour' : 'group_tour';
                                            $colOrigin = $groupLabel . ': ' . $pageTitle;
                                        @endphp
                                        <div class="d-flex pt-2 border-top" style="gap: 8px;">
                                            <a href="{{ route('tours.show', $tour['slug']) }}" class="shi-btn btncol flex-fill text-center" style="padding: 7px 10px; font-size: 12px;">View Itinerary</a>
                                            <a href="{{ route('contact', ['tour' => $tour['slug'], 'source' => $colSource, 'origin' => $colOrigin]) }}" class="shi-btn flex-fill text-center" style="padding: 7px 10px; font-size: 12px;">Book Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="tt-modern-card text-center py-5">
                    <p class="text-muted mb-3">No packages found in this category.</p>
                    <a href="{{ route('tours.index') }}" class="shi-btn btncol d-inline-block">Browse All Tibet Tours</a>
                </div>
            @endif

            <div class="mt-2">
                @include('frontend.includes.pagination', ['paginator' => $paginator])
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .tt-collection-swiper {
        overflow: hidden;
        padding: 8px 2px 14px;
    }
    .tt-collection-swiper .swiper-slide {
        height: auto;
        display: flex;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swiper === 'undefined') {
            return;
        }
        document.querySelectorAll('.tt-collection-swiper').forEach(function (el) {
            var isRtl = el.classList.contains('tt-collection-swiper-rtl');
            var instance = new Swiper(el, {
                slidesPerView: 1,
                slidesPerGroup: 1,
                spaceBetween: 18,
                loop: true,
                speed: 450,
                autoplay: {
                    delay: 1400,
                    disableOnInteraction: false,
                    reverseDirection: isRtl
                },
                breakpoints: {
                    576: { slidesPerView: 2, spaceBetween: 18 },
                    768: { slidesPerView: 3, spaceBetween: 20 },
                    992: { slidesPerView: 4, spaceBetween: 22 }
                }
            });
            el.addEventListener('mouseenter', function () {
                if (instance.autoplay) {
                    instance.autoplay.stop();
                }
            });
            el.addEventListener('mouseleave', function () {
                if (instance.autoplay) {
                    instance.autoplay.start();
                }
            });
        });
    });
</script>
@endpush
