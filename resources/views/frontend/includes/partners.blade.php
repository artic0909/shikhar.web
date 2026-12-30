{{-- Accreditations & Partner Carousel --}}
<div class="shi-white-bg">
    <div class="container">
        <div class="shi-main-hdg">{{ $partnersSection['title'] ?? 'Licensed Tibet & Himalayan Operations' }}</div>
        <p class="shi-txtpar">{{ $partnersSection['subtitle'] ?? '' }}</p>

        @if(isset($footerPartners) && $footerPartners->isNotEmpty())
            <div class="tt-partner-swiper swiper-container">
                <div class="swiper-wrapper align-items-center">
                    @foreach($footerPartners as $partner)
                        @php
                            $partnerHref = trim((string) ($partner->url ?? ''));
                            if ($partnerHref !== '' && ! str_starts_with($partnerHref, 'http') && ! str_starts_with($partnerHref, '/')) {
                                $partnerHref = 'https://' . $partnerHref;
                            }
                        @endphp
                        <div class="swiper-slide">
                            @if($partnerHref !== '')
                                <a href="{{ $partnerHref }}" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; justify-content: center;">
                                    <img src="{{ asset($partner->image) }}" alt="{{ $partner->name }}" loading="lazy" />
                                </a>
                            @else
                                <img src="{{ asset($partner->image) }}" alt="{{ $partner->name }}" loading="lazy" />
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="clr"></div>
    </div>
</div>
