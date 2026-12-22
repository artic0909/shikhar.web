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
            @if($activeType === 'client-feedback')
                <div class="row">
                    @foreach($clientFeedback as $item)
                        <div class="col-12 col-md-6 col-lg-4 mb-4">
                            <div class="tt-modern-card h-100">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="tt-stars">
                                        @for($i = 0; $i < 5; $i++)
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
                                        <div class="small text-muted">{{ $item['country'] }} &bull; {{ $item['date'] }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif($activeType === 'video-feedback')
                <div class="row">
                    @foreach($videoFeedback as $video)
                        <div class="col-12 col-md-6 col-lg-4 mb-4">
                            <div class="tt-modern-card p-0 overflow-hidden h-100">
                                <div class="tt-video-thumb">
                                    <img src="{{ asset($video['image']) }}" alt="{{ $video['title'] }}" />
                                    <span class="tt-video-badge"><i class="fa fa-video-camera mr-1"></i> {{ $video['duration'] }}</span>
                                    <a href="{{ route('contact') }}" class="tt-play-btn" title="Watch / Request Video Story">
                                        <i class="fa fa-play"></i>
                                    </a>
                                </div>
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <span class="tt-badge-soft mb-2 align-self-start">{{ $video['route'] }}</span>
                                    <h5 class="font-weight-bold text-dark mb-2">{{ $video['title'] }}</h5>
                                    <p class="text-muted small mb-3 flex-grow-1">{{ $video['summary'] }}</p>
                                    <div class="small font-weight-bold text-dark">{{ $video['guest'] }} &bull; {{ $video['country'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif($activeType === 'travel-stories')
                <div class="row">
                    @foreach($travelStories as $story)
                        <div class="col-12 col-md-6 mb-4">
                            <div class="tt-modern-card p-0 overflow-hidden h-100">
                                <img src="{{ asset($story['image']) }}" alt="{{ $story['title'] }}" class="w-100" style="height: 240px; object-fit: cover;" />
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="tt-badge-soft">{{ $story['tag'] }}</span>
                                        <span class="small text-muted">{{ $story['read_time'] }}</span>
                                    </div>
                                    <h4 class="font-weight-bold text-dark mb-2">{{ $story['title'] }}</h4>
                                    <p class="text-muted mb-3 flex-grow-1" style="line-height: 1.65;">{{ $story['excerpt'] }}</p>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                        <span class="small font-weight-bold text-dark">By {{ $story['author'] }}</span>
                                        <a href="{{ route('tours.show', $story['tour_slug']) }}" class="shi-btn btncol" style="padding: 6px 14px; font-size: 13px;">Explore Route</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif($activeType === 'tripadvisor-review')
                <div class="tt-tripadvisor-summary mb-4">
                    <div class="row align-items-center">
                        <div class="col-12 col-md-8 mb-3 mb-md-0">
                            <span class="tt-badge-soft mb-2 d-inline-block">Tripadvisor Verified</span>
                            <h3 class="font-weight-bold text-dark mb-1">5.0 / 5.0 Excellent Rating</h3>
                            <p class="text-muted mb-0">Based on verified reviews for Lhasa Cultural Tours, Everest Base Camp, and Mount Kailash Yatra.</p>
                        </div>
                        <div class="col-12 col-md-4 text-md-right">
                            <a href="{{ route('contact') }}" class="shi-btn btncol d-inline-block">Plan Your Trip</a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    @foreach($tripadvisorReviews as $review)
                        <div class="col-12 col-md-6 mb-4">
                            <div class="tt-modern-card h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="tt-ta-bubbles">
                                        <span></span><span></span><span></span><span></span><span></span>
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
                </div>
            @endif
        </div>
    </div>
@endsection
