@extends('frontend.layouts.app')

@php
    $titles = [
        'client-feedback' => 'Client Feedback | Tibet Trekking Tour',
        'video-feedback' => 'Video Feedback | Tibet Trekking Tour',
        'travel-stories' => 'Travel Stories | Tibet Trekking Tour',
        'tripadvisor-review' => 'Tripadvisor Reviews | Tibet Trekking Tour',
    ];
    $headings = [
        'client-feedback' => 'Client Feedback',
        'video-feedback' => 'Video Feedback',
        'travel-stories' => 'Travel Stories',
        'tripadvisor-review' => 'Tripadvisor Reviews',
    ];
    $subtitles = [
        'client-feedback' => 'Verified reviews from international travelers who explored Lhasa, Everest Base Camp, and Mount Kailash with our local Tibetan team.',
        'video-feedback' => 'Watch real travelers share their plateau acclimatization, monastery visits, and overland experiences across Tibet.',
        'travel-stories' => 'In-depth journey journals from the Roof of the World — from Barkhor Kora mornings to Dolma La Pass.',
        'tripadvisor-review' => 'Consistently rated 5.0 / 5.0 for direct Lhasa operations, permit reliability, and high-altitude safety.',
    ];
@endphp

@section('title', $titles[$activeType] ?? 'Testimonials | Tibet Trekking Tour')

@section('content')
    <div class="bradcum">
        <div class="container">
            <div class="row">
                <ul id="breadcrumbs-one">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('testimonials.show', 'client-feedback') }}">Testimonial</a></li>
                    <li><a href="#" class="current">{{ $headings[$activeType] ?? 'Testimonials' }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="tt-modern-hero">
        <div class="container">
            <span class="tt-modern-pill">Verified Guest Experiences</span>
            <h1>{{ $headings[$activeType] ?? 'Testimonials' }}</h1>
            <p>{{ $subtitles[$activeType] ?? '' }}</p>

            <div class="tt-modern-tabs">
                <a href="{{ route('testimonials.show', 'client-feedback') }}" class="tt-modern-tab {{ $activeType === 'client-feedback' ? 'active' : '' }}">
                    <i class="fa fa-comments-o"></i> Client Feedback
                </a>
                <a href="{{ route('testimonials.show', 'video-feedback') }}" class="tt-modern-tab {{ $activeType === 'video-feedback' ? 'active' : '' }}">
                    <i class="fa fa-play-circle-o"></i> Video Feedback
                </a>
                <a href="{{ route('testimonials.show', 'travel-stories') }}" class="tt-modern-tab {{ $activeType === 'travel-stories' ? 'active' : '' }}">
                    <i class="fa fa-book"></i> Travel Stories
                </a>
                <a href="{{ route('testimonials.show', 'tripadvisor-review') }}" class="tt-modern-tab {{ $activeType === 'tripadvisor-review' ? 'active' : '' }}">
                    <i class="fa fa-star"></i> Tripadvisor Review
                </a>
            </div>
        </div>
    </div>

    <div class="tt-modern-section">
        <div class="container">
            @php
                $fillRow = function (array $items, int $min = 6): array {
                    if (empty($items)) {
                        return [];
                    }
                    $out = $items;
                    while (count($out) < $min) {
                        $out = array_merge($out, $items);
                    }
                    return $out;
                };
            @endphp
            @if($activeType === 'client-feedback')
                @php
                    $fbHalf = (int) ceil(count($clientFeedback) / 2);
                    $fbRow1 = $fillRow(array_slice($clientFeedback, 0, $fbHalf));
                    $fbRow2 = $fillRow(array_slice($clientFeedback, $fbHalf));
                    if (empty($fbRow2)) {
                        $fbRow2 = $fbRow1;
                    }
                @endphp
                @if(!empty($fbRow1))
                {{-- Row 1: Left to Right --}}
                <div class="tt-marquee-wrap mb-3">
                    <div class="tt-marquee-track tt-marquee-ltr">
                        @for($dup = 0; $dup < 2; $dup++)
                            @foreach($fbRow1 as $item)
                                <div class="tt-marquee-item">
                                    <div class="tt-modern-card h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div class="tt-stars">
                                                @for($i = 0; $i < ($item['rating'] ?? 5); $i++)
                                                    <i class="fa fa-star"></i>
                                                @endfor
                                            </div>
                                            <span class="tt-badge-soft">{{ $item['tour'] }}</span>
                                        </div>
                                        <p class="tt-quote">&ldquo;{{ $item['quote'] }}&rdquo;</p>
                                        <div class="tt-author-row mt-auto pt-3">
                                            <div class="tt-avatar">{{ substr($item['name'], 0, 1) }}</div>
                                            <div>
                                                <div class="font-weight-bold text-dark">{{ $item['name'] }}</div>
                                                <div class="small text-muted">{{ $item['country'] }}@if(!empty($item['country']) && !empty($item['date'])) &bull; @endif{{ $item['date'] }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>

                {{-- Row 2: Right to Left --}}
                <div class="tt-marquee-wrap">
                    <div class="tt-marquee-track tt-marquee-rtl">
                        @for($dup = 0; $dup < 2; $dup++)
                            @foreach($fbRow2 as $item)
                                <div class="tt-marquee-item">
                                    <div class="tt-modern-card h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div class="tt-stars">
                                                @for($i = 0; $i < ($item['rating'] ?? 5); $i++)
                                                    <i class="fa fa-star"></i>
                                                @endfor
                                            </div>
                                            <span class="tt-badge-soft">{{ $item['tour'] }}</span>
                                        </div>
                                        <p class="tt-quote">&ldquo;{{ $item['quote'] }}&rdquo;</p>
                                        <div class="tt-author-row mt-auto pt-3">
                                            <div class="tt-avatar">{{ substr($item['name'], 0, 1) }}</div>
                                            <div>
                                                <div class="font-weight-bold text-dark">{{ $item['name'] }}</div>
                                                <div class="small text-muted">{{ $item['country'] }}@if(!empty($item['country']) && !empty($item['date'])) &bull; @endif{{ $item['date'] }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>
                @endif
            @elseif($activeType === 'video-feedback')
                @php
                    $vfRow1 = $fillRow($videoFeedback);
                    $vfRow2 = $fillRow(array_reverse($videoFeedback));
                @endphp
                @if(!empty($vfRow1))
                {{-- Row 1: Left to Right --}}
                <div class="tt-marquee-wrap mb-3">
                    <div class="tt-marquee-track tt-marquee-ltr">
                        @for($dup = 0; $dup < 2; $dup++)
                            @foreach($vfRow1 as $video)
                                <div class="tt-marquee-item">
                                    <div class="tt-modern-card p-0 overflow-hidden h-100">
                                        <div class="tt-video-thumb">
                                            <img src="{{ asset($video['image']) }}" alt="{{ $video['title'] }}" />
                                            <span class="tt-video-badge"><i class="fa fa-video-camera mr-1"></i> {{ $video['duration'] }}</span>
                                            <a href="{{ !empty($video['video_url']) ? $video['video_url'] : route('contact') }}" @if(!empty($video['video_url'])) target="_blank" rel="noopener" @endif class="tt-play-btn" title="Watch / Request Video Story">
                                                <i class="fa fa-play"></i>
                                            </a>
                                        </div>
                                        <div class="p-3 d-flex flex-column flex-grow-1">
                                            <span class="tt-badge-soft mb-2 align-self-start">{{ $video['route'] }}</span>
                                            <h5 class="font-weight-bold text-dark mb-1" style="font-size: 15px; line-height: 1.35;">{{ $video['title'] }}</h5>
                                            <p class="text-muted small mb-2 flex-grow-1 tt-clamp-2">{{ $video['summary'] }}</p>
                                            <div class="small font-weight-bold text-dark pt-2 border-top">{{ $video['guest'] }}@if(!empty($video['country'])) &bull; {{ $video['country'] }}@endif</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>

                {{-- Row 2: Right to Left --}}
                <div class="tt-marquee-wrap">
                    <div class="tt-marquee-track tt-marquee-rtl">
                        @for($dup = 0; $dup < 2; $dup++)
                            @foreach($vfRow2 as $video)
                                <div class="tt-marquee-item">
                                    <div class="tt-modern-card p-0 overflow-hidden h-100">
                                        <div class="tt-video-thumb">
                                            <img src="{{ asset($video['image']) }}" alt="{{ $video['title'] }}" />
                                            <span class="tt-video-badge"><i class="fa fa-video-camera mr-1"></i> {{ $video['duration'] }}</span>
                                            <a href="{{ !empty($video['video_url']) ? $video['video_url'] : route('contact') }}" @if(!empty($video['video_url'])) target="_blank" rel="noopener" @endif class="tt-play-btn" title="Watch / Request Video Story">
                                                <i class="fa fa-play"></i>
                                            </a>
                                        </div>
                                        <div class="p-3 d-flex flex-column flex-grow-1">
                                            <span class="tt-badge-soft mb-2 align-self-start">{{ $video['route'] }}</span>
                                            <h5 class="font-weight-bold text-dark mb-1" style="font-size: 15px; line-height: 1.35;">{{ $video['title'] }}</h5>
                                            <p class="text-muted small mb-2 flex-grow-1 tt-clamp-2">{{ $video['summary'] }}</p>
                                            <div class="small font-weight-bold text-dark pt-2 border-top">{{ $video['guest'] }}@if(!empty($video['country'])) &bull; {{ $video['country'] }}@endif</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>
                @endif
            @elseif($activeType === 'travel-stories')
                @php
                    $stHalf = (int) ceil(count($travelStories) / 2);
                    $stRow1 = $fillRow(array_slice($travelStories, 0, $stHalf));
                    $stRow2 = $fillRow(array_slice($travelStories, $stHalf));
                    if (empty($stRow2)) {
                        $stRow2 = $stRow1;
                    }
                @endphp
                @if(!empty($stRow1))
                {{-- Row 1: Left to Right --}}
                <div class="tt-marquee-wrap mb-3">
                    <div class="tt-marquee-track tt-marquee-ltr">
                        @for($dup = 0; $dup < 2; $dup++)
                            @foreach($stRow1 as $story)
                                <div class="tt-marquee-item-wide">
                                    <div class="tt-modern-card p-0 overflow-hidden h-100">
                                        <img src="{{ asset($story['image']) }}" alt="{{ $story['title'] }}" class="w-100" style="height: 160px; object-fit: cover;" />
                                        <div class="p-3 d-flex flex-column flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="tt-badge-soft">{{ $story['tag'] }}</span>
                                                <span class="small text-muted">{{ $story['read_time'] }}</span>
                                            </div>
                                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 15.5px; line-height: 1.35;">{{ $story['title'] }}</h4>
                                            <p class="text-muted small mb-2 flex-grow-1 tt-clamp-3" style="line-height: 1.5;">{{ $story['excerpt'] }}</p>
                                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                                <span class="small font-weight-bold text-dark">By {{ $story['author'] }}</span>
                                                <a href="{{ route('tours.show', $story['tour_slug']) }}" class="shi-btn btncol" style="padding: 5px 12px; font-size: 12px;">Explore Route</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>

                {{-- Row 2: Right to Left --}}
                <div class="tt-marquee-wrap">
                    <div class="tt-marquee-track tt-marquee-rtl">
                        @for($dup = 0; $dup < 2; $dup++)
                            @foreach($stRow2 as $story)
                                <div class="tt-marquee-item-wide">
                                    <div class="tt-modern-card p-0 overflow-hidden h-100">
                                        <img src="{{ asset($story['image']) }}" alt="{{ $story['title'] }}" class="w-100" style="height: 160px; object-fit: cover;" />
                                        <div class="p-3 d-flex flex-column flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="tt-badge-soft">{{ $story['tag'] }}</span>
                                                <span class="small text-muted">{{ $story['read_time'] }}</span>
                                            </div>
                                            <h4 class="font-weight-bold text-dark mb-1" style="font-size: 15.5px; line-height: 1.35;">{{ $story['title'] }}</h4>
                                            <p class="text-muted small mb-2 flex-grow-1 tt-clamp-3" style="line-height: 1.5;">{{ $story['excerpt'] }}</p>
                                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                                <span class="small font-weight-bold text-dark">By {{ $story['author'] }}</span>
                                                <a href="{{ route('tours.show', $story['tour_slug']) }}" class="shi-btn btncol" style="padding: 5px 12px; font-size: 12px;">Explore Route</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>
                @endif
            @elseif($activeType === 'tripadvisor-review')
                @php
                    $taAvgRating = !empty($tripadvisorReviews)
                        ? number_format(collect($tripadvisorReviews)->avg('rating'), 1)
                        : '0.0';
                @endphp
                <div class="tt-tripadvisor-summary mb-4">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-8 mb-3 mb-md-0">
                            <span class="tt-badge-soft mb-2 d-inline-block">Tripadvisor Verified</span>
                            <h3 class="font-weight-bold text-dark mb-1">{{ $taAvgRating }} / 5.0 Excellent Rating</h3>
                            <p class="text-muted mb-0">Based on {{ count($tripadvisorReviews) }} verified {{ count($tripadvisorReviews) === 1 ? 'review' : 'reviews' }} for Lhasa Cultural Tours, Everest Base Camp, and Mount Kailash Yatra.</p>
                        </div>
                        <div class="col-12 col-md-4 text-md-right">
                            <a href="{{ route('contact', ['source' => 'testimonial', 'origin' => 'Testimonials: ' . ($pageTitle ?? 'Reviews')]) }}" class="shi-btn btncol d-inline-block">Plan Your Trip</a>
                        </div>
                    </div>
                </div>

                @php
                    $taHalf = (int) ceil(count($tripadvisorReviews) / 2);
                    $taRow1 = $fillRow(array_slice($tripadvisorReviews, 0, $taHalf));
                    $taRow2 = $fillRow(array_slice($tripadvisorReviews, $taHalf));
                    if (empty($taRow2)) {
                        $taRow2 = $taRow1;
                    }
                @endphp
                @if(!empty($taRow1))
                {{-- Row 1: Left to Right --}}
                <div class="tt-marquee-wrap mb-3">
                    <div class="tt-marquee-track tt-marquee-ltr">
                        @for($dup = 0; $dup < 2; $dup++)
                            @foreach($taRow1 as $review)
                                <div class="tt-marquee-item-wide">
                                    <div class="tt-modern-card h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="tt-ta-bubbles">
                                                @for($i = 0; $i < ($review['rating'] ?? 5); $i++)
                                                    <span></span>
                                                @endfor
                                            </div>
                                            <span class="small text-muted">{{ $review['date'] }}</span>
                                        </div>
                                        <h5 class="font-weight-bold text-dark mb-2">{{ $review['headline'] }}</h5>
                                        <p class="tt-quote mb-3">&ldquo;{{ $review['body'] }}&rdquo;</p>
                                        <div class="small font-weight-bold text-dark mt-auto">
                                            {{ $review['author'] }} &bull; <span class="text-muted font-weight-normal">{{ $review['trip'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>

                {{-- Row 2: Right to Left --}}
                <div class="tt-marquee-wrap">
                    <div class="tt-marquee-track tt-marquee-rtl">
                        @for($dup = 0; $dup < 2; $dup++)
                            @foreach($taRow2 as $review)
                                <div class="tt-marquee-item-wide">
                                    <div class="tt-modern-card h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="tt-ta-bubbles">
                                                @for($i = 0; $i < ($review['rating'] ?? 5); $i++)
                                                    <span></span>
                                                @endfor
                                            </div>
                                            <span class="small text-muted">{{ $review['date'] }}</span>
                                        </div>
                                        <h5 class="font-weight-bold text-dark mb-2">{{ $review['headline'] }}</h5>
                                        <p class="tt-quote mb-3">&ldquo;{{ $review['body'] }}&rdquo;</p>
                                        <div class="small font-weight-bold text-dark mt-auto">
                                            {{ $review['author'] }} &bull; <span class="text-muted font-weight-normal">{{ $review['trip'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>
                @endif
            @endif
        </div>
    </div>
@endsection
