@extends('frontend.layouts.app')

@php
    $pageTitles = [
        'all' => 'About Us | Tibet Trekking Tour',
        'our-story' => 'Our Story | Tibet Trekking Tour',
        'why-travel-with-us' => 'Why Travel With Us | Tibet Trekking Tour',
        'tibet-permit-guide' => 'Tibet Travel Permit Guide | Tibet Trekking Tour',
        'altitude-safety' => 'Altitude & Safety Guide | Tibet Trekking Tour',
    ];
    $breadcrumbLabels = [
        'all' => 'Our Story',
        'our-story' => 'Our Story',
        'why-travel-with-us' => 'Why Travel With Us',
        'tibet-permit-guide' => 'Tibet Permit Guide',
        'altitude-safety' => 'Altitude & Safety',
    ];
    $section = $activeSection ?? 'all';
    $activeTab = $section === 'all' ? 'our-story' : $section;
@endphp

@section('title', $pageTitles[$section] ?? 'About Us | Tibet Trekking Tour')

@push('styles')
<style>
    .tt-about-full {
        width: 100% !important;
        float: none !important;
        padding-right: 0 !important;
    }
    .tt-about-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 14px;
        margin-bottom: 26px;
    }
    .tt-about-tab-btn {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        color: #1e293b;
        font-weight: 600;
        font-size: 14px;
        padding: 10px 20px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .tt-about-tab-btn:hover {
        border-color: #eab308;
        background: #fef9c3;
        color: #1e293b;
    }
    .tt-about-tab-btn.active {
        background: linear-gradient(135deg, #f6c431 0%, #eab308 100%);
        border-color: #eab308;
        color: #1e293b;
        box-shadow: 0 6px 16px rgba(234, 179, 8, 0.28);
    }
    .tt-about-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 34px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    }
    .tt-about-card h1 {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 3px solid #eab308;
        display: inline-block;
    }

    /* Stacked Individual Sections Below */
    .tt-stacked-section {
        margin-top: 32px;
        border-radius: 14px;
        padding: 32px;
    }
    .tt-sec-nav-strip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    .tt-sec-title {
        font-size: 22px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }
    .tt-sec-sub {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 20px;
    }
    .tt-quick-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #1e293b;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease;
    }
    .tt-quick-pill:hover {
        background: #eab308;
        border-color: #eab308;
        color: #1e293b;
        transform: translateY(-2px);
    }
    .tt-sec-why {
        background: linear-gradient(135deg, #fefce8 0%, #fef9c3 100%);
        border: 1px solid #fde047;
    }
    .tt-why-mini-card {
        background: #ffffff;
        border-radius: 10px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        height: 100%;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        font-weight: 600;
        color: #1e293b;
        font-size: 14px;
    }
    .tt-why-mini-card i {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #1e293b;
        color: #fbbf24;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .tt-sec-experts {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: #ffffff;
        border-left: 5px solid #eab308;
    }
    .tt-expert-item {
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 10px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        color: #f8fafc;
        height: 100%;
    }
    .tt-expert-item i {
        font-size: 22px;
        color: #fbbf24;
    }
    .tt-expert-item a {
        color: #f8fafc;
        font-weight: 600;
    }
    .tt-sec-regions {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
    }
    .tt-region-chip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #1e293b;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease;
    }
    .tt-region-chip:hover {
        background: #1e293b;
        border-color: #1e293b;
        color: #fbbf24;
    }
    @media (max-width: 575.98px) {
        .tt-about-card,
        .tt-stacked-section {
            padding: 20px 16px;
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
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="#" class="current">{{ $breadcrumbLabels[$section] ?? 'Our Story' }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="staicblk">
        <div class="container">
            {{-- Full-width Main Content with Tab Switcher (default: Our Story) --}}
            <div class="frmblkleft tt-about-full">
                @php
                    $tabDefs = [
                        'our-story' => ['icon' => 'fa-book', 'fallbackTitle' => 'Our Story'],
                        'why-travel-with-us' => ['icon' => 'fa-star', 'fallbackTitle' => 'Why Travel With Us'],
                        'tibet-permit-guide' => ['icon' => 'fa-id-card-o', 'fallbackTitle' => 'Tibet Permit Guide'],
                        'altitude-safety' => ['icon' => 'fa-heartbeat', 'fallbackTitle' => 'Altitude & Safety'],
                    ];
                @endphp
                <div class="tt-about-tabs" id="aboutTabs" role="tablist">
                    @foreach($tabDefs as $slug => $meta)
                        @php $pg = $aboutPages[$slug] ?? null; @endphp
                        <button type="button" class="tt-about-tab-btn {{ $activeTab === $slug ? 'active' : '' }}" data-tab-filter="{{ $slug }}">
                            <i class="fa {{ $meta['icon'] }}"></i> {{ $pg?->title ?? $meta['fallbackTitle'] }}
                        </button>
                    @endforeach
                </div>

                <div class="tt-about-card">
                    @foreach($tabDefs as $slug => $meta)
                        @php $pg = $aboutPages[$slug] ?? null; @endphp
                        <div id="{{ $slug }}" class="tt-about-section {{ $activeTab === $slug ? '' : 'd-none' }}" data-section-name="{{ $slug }}">
                            <h1>{{ $pg?->title ?? $meta['fallbackTitle'] }}</h1>
                            @if($pg?->subtitle)
                                <p><strong>{{ $pg->subtitle }}</strong></p>
                            @endif
                            @if($pg?->content)
                                <div class="tt-about-rich-body">{!! $pg->content !!}</div>
                            @else
                                <p class="text-muted">Content can be updated from the Admin Panel under Pages.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>



            {{-- Section 2: Why Book With Us? (Stacked Full-Width) --}}
            <div class="tt-stacked-section tt-sec-why">
                <h2 class="tt-sec-title">Why Book With Us?</h2>
                <p class="tt-sec-sub">Direct local operations built around guest safety, permits, and authentic cultural access.</p>
                <div class="row">
                    @php
                        $whyIcons = ['fa-map-pin', 'fa-users', 'fa-tag', 'fa-id-card-o', 'fa-line-chart', 'fa-medkit'];
                    @endphp
                    @foreach($whyItems as $idx => $item)
                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                            <div class="tt-why-mini-card"><i class="fa {{ $whyIcons[$idx % count($whyIcons)] }}"></i> {{ $item['title'] ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Section 3: Ask Our Experts (Stacked Full-Width) --}}
            @php
                $aboutPhone = $siteSettings['contact_phone'] ?? '+977 1 555 0198';
                $aboutEmail = $siteSettings['contact_email'] ?? 'info@tibettrekkingtour.com';
            @endphp
            <div class="tt-stacked-section tt-sec-experts">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                    <div>
                        <h2 class="tt-sec-title text-white mb-1">Ask Our Experts</h2>
                        <p class="mb-0" style="color: #cbd5e1; font-size: 14px;">Speak directly with our Lhasa &amp; Kathmandu travel specialists for custom itineraries and permit advice.</p>
                    </div>
                    <a href="{{ route('contact', ['source' => 'about', 'origin' => 'About Us Page']) }}" class="btn btn-warning font-weight-bold mt-3 mt-md-0" style="background: #eab308; border-color: #eab308; color: #1e293b; border-radius: 8px; padding: 10px 22px;">
                        Send Custom Enquiry <i class="fa fa-paper-plane ml-1"></i>
                    </a>
                </div>
                <div class="row">
                    <div class="col-12 col-md-4 mb-3 mb-md-0">
                        <div class="tt-expert-item">
                            <i class="fa fa-phone-square"></i>
                            <div>
                                <div class="small" style="color: #94a3b8;">Direct Phone</div>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $aboutPhone) }}">{{ $aboutPhone }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3 mb-md-0">
                        <div class="tt-expert-item">
                            <i class="fa fa-whatsapp"></i>
                            <div>
                                <div class="small" style="color: #94a3b8;">Instant Chat</div>
                                <a href="{{ $whatsappHref }}" @if(str_starts_with($whatsappHref, 'http')) target="_blank" rel="noopener" @endif>WhatsApp Helpdesk</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="tt-expert-item">
                            <i class="fa fa-envelope"></i>
                            <div>
                                <div class="small" style="color: #94a3b8;">Email Desk</div>
                                <a href="mailto:{{ $aboutEmail }}">{{ $aboutEmail }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section 4: Top Tibet Regions (Stacked Full-Width) --}}
            <div class="tt-stacked-section tt-sec-regions">
                <h2 class="tt-sec-title">Top Tibet Regions</h2>
                <p class="tt-sec-sub">Explore iconic destinations across the Tibetan plateau.</p>
                <div class="row">
                    @foreach($topRegions as $region)
                        <div class="col-12 col-sm-6 col-lg-4 mb-3">
                            <a href="{{ route('tours.index', ['destination' => $region->slug]) }}" class="tt-region-chip">
                                <span>{{ $region->title }}</span>
                                <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () {
        function selectAboutTab(filter) {
            $('.tt-about-tab-btn').removeClass('active');
            $('.tt-about-tab-btn[data-tab-filter="' + filter + '"]').addClass('active');
            $('.tt-about-section').addClass('d-none');
            $('.tt-about-section[data-section-name="' + filter + '"]').removeClass('d-none');
        }

        $('.tt-about-tab-btn').on('click', function () {
            selectAboutTab($(this).data('tab-filter'));
        });

        $('[data-tab-link]').on('click', function (e) {
            e.preventDefault();
            var filter = $(this).data('tab-link');
            selectAboutTab(filter);
            $('html, body').animate({ scrollTop: $('#aboutTabs').offset().top - 100 }, 250);
        });
    });
</script>
@endpush
