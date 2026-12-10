{{-- Accreditations & Partner Carousel --}}
<div class="shi-white-bg">
    <div class="container">
        <div class="shi-main-hdg">Licensed Tibet &amp; Himalayan Operations</div>
        <p class="shi-txtpar">Authorized for Tibet Travel Permit processing, Mount Kailash overland expeditions, and high-altitude trekking logistics across the Tibetan plateau.</p>

        @php
            $partnerImages = \Illuminate\Support\Facades\File::exists(public_path('partner'))
                ? collect(\Illuminate\Support\Facades\File::files(public_path('partner')))
                    ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']))
                    ->sortBy(fn ($file) => $file->getFilename())
                    ->values()
                : collect();
        @endphp

        @if($partnerImages->isNotEmpty())
            <div class="tt-partner-swiper swiper-container">
                <div class="swiper-wrapper align-items-center">
                    @foreach($partnerImages as $partner)
                        <div class="swiper-slide">
                            <img src="{{ asset('partner/' . $partner->getFilename()) }}" alt="{{ pathinfo($partner->getFilename(), PATHINFO_FILENAME) }}" loading="lazy" />
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="clr"></div>
    </div>
</div>
