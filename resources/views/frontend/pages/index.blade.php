@extends('frontend.layouts.app')

@section('hero')
    <div class="newslide">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                @foreach($heroSlides as $slide)
                    <div class="swiper-slide" style="background-image:url({{ asset($slide->image) }});">
                        <div class="backoverlay"></div>
                        <div class="offerslidernew">
                            <div class="head1">{{ $slide->title }}</div>
                            @if($slide->subtitle)
                                <div class="subhead1">{{ $slide->subtitle }}</div>
                            @endif
                            @if($slide->highlight_text)
                                <div class="ptxt">{{ $slide->highlight_text }}</div>
                            @endif
                            <div class="sbtns">
                                <a href="{{ $slide->button_url ?: route('tours.index') }}">{{ $slide->button_label ?: 'Explore Tours' }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="swiper-pagination swiper-pagination-white"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
@endsection

@section('content')
    {{-- 1. Find a Tour Search Bar (shikhar.com UI) --}}
    <div class="shi-searchbg sec-slide-effect" @if(!empty($homeSections['find_tour']['bg_image'])) style="background-image:url('{{ asset($homeSections['find_tour']['bg_image']) }}'); background-size:cover; background-position:center;" @endif>
        <div class="container">
            <form name="formnewsearch" method="get" action="{{ route('tours.index') }}">
                <ul class="shi-serblk">
                    <li class="shi-seahead">{{ $homeSections['find_tour']['title'] ?? 'Find a Tour' }}</li>
                    <li>
                        <select class="form-control" name="theme" id="theme_id">
                            <option value="">Select Theme</option>
                            @foreach($themes as $theme)
                                <option value="{{ $theme->slug }}">{{ $theme->title }}</option>
                            @endforeach
                        </select>
                    </li>
                    <li>
                        <select class="form-control" name="destination" id="page_id">
                            <option value="">Select Destination</option>
                            @foreach($destinations as $dest)
                                <option value="{{ $dest->slug }}">{{ $dest->title }}</option>
                            @endforeach
                        </select>
                    </li>
                    <li>
                        <select class="form-control" id="days" name="days">
                            <option value="">Select Days</option>
                            <option value="1-4">1 &ndash; 4 Days</option>
                            <option value="4-6">4 &ndash; 6 Days</option>
                            <option value="7-10">7 &ndash; 10 Days</option>
                            <option value="11-15">11 &ndash; 15 Days</option>
                            <option value="16+">16+ Days</option>
                        </select>
                    </li>
                    <li>
                        <input type="month" class="form-control" name="month" id="destination_of_month_id" min="{{ now()->format('Y-m') }}" value="{{ request('month') }}" title="Select Travel Month & Year">
                    </li>
                    <li>
                        <input id="searchbtn" type="submit" value="Search" class="shi-btn" />
                    </li>
                </ul>
            </form>
        </div>
    </div>

    {{-- 2. Travel That Matches Your Spirit (shikhar.com UI) --}}
    <div class="shi-toppacknew sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt">{{ $homeSections['spirit']['title'] ?? 'Travel That Matches Your Spirit' }}</div>
            <div class="shi-subheadtxt">{{ $homeSections['spirit']['subtitle'] ?? 'Whether you seek sacred pilgrimage, high-altitude trails, or ancient monastic heritage – we craft your route' }}</div>

            <div class="row martop40">
                <div class="popupsliderblk">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            @foreach($themes as $theme)
                                <div class="swiper-slide">
                                    <div class="edublk">
                                        <a href="{{ route('tours.index', ['theme' => $theme->slug]) }}">
                                            <div class="overleynew">
                                                <div class="thhead">{{ $theme->title }}</div>
                                            </div>
                                            <img src="{{ asset($theme->image ?: 'img/Potala.webp') }}" alt="{{ $theme->title }}" />
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Featured Tibet & Himalayan Tours (shikhar.com shi-onpack UI) --}}
    <div class="shi-onpack sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt"><span style="font-size: 80%;">{{ $homeSections['featured_tours']['title'] ?? 'Featured Tibet & Himalayan Tours' }}</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">{{ $homeSections['featured_tours']['subtitle'] ?? '' }}</span></div>

            <ul class="tourlist">
                @foreach($featuredTours as $tour)
                    <li @if($loop->iteration === 2) class="applytri" @endif>
                        <div class="tourinner">
                            <a href="{{ route('tours.show', $tour->slug) }}">
                                <img src="{{ asset($tour->image ?: 'img/Potala.webp') }}" alt="{{ $tour->short_title ?: $tour->title }}" />
                            </a>
                            <div class="shi-tourcontentblk">
                                <div class="shi-durationinner">{{ $tour->duration }}</div>
                                <div class="shi-theadinner"><a href="{{ route('tours.show', $tour->slug) }}">{{ $tour->short_title ?: $tour->title }}</a></div>
                                <p class="shi-textinner">{{ $tour->route ?: \Illuminate\Support\Str::limit($tour->highlights, 110) }}</p>
                                <a href="{{ route('contact', ['tour' => $tour->slug, 'source' => 'home', 'origin' => 'Home Page: Featured Tours']) }}" class="shi-btn btncol">Book Now</a>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="viewallblk">
                <a href="{{ route('tours.index') }}" class="shi-btn btncol">View All Featured Tours</a>
            </div>
        </div>
    </div>

    {{-- 4. Kailash Yatra & High-Altitude Treks (shikhar.com shi-toppack UI) --}}
    <div class="shi-toppack sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt"><span style="font-size: 80%;">{{ $homeSections['kailash_treks']['title'] ?? 'Kailash Yatra & High-Altitude Treks' }}</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">{{ $homeSections['kailash_treks']['subtitle'] ?? '' }}</span></div>

            <ul class="tourlist">
                @foreach($kailashTours as $tour)
                    <li @if($loop->iteration === 2) class="applytri" @endif>
                        <div class="tourinner">
                            <a href="{{ route('tours.show', $tour->slug) }}">
                                <img src="{{ asset($tour->image ?: 'img/Potala.webp') }}" alt="{{ $tour->short_title ?: $tour->title }}" />
                            </a>
                            <div class="shi-tourcontentblk">
                                <div class="shi-durationinner">{{ $tour->duration }}</div>
                                <div class="shi-theadinner"><a href="{{ route('tours.show', $tour->slug) }}">{{ $tour->short_title ?: $tour->title }}</a></div>
                                <p class="shi-textinner">{{ $tour->route ?: \Illuminate\Support\Str::limit($tour->highlights, 110) }}</p>
                                <a href="{{ route('contact', ['tour' => $tour->slug, 'source' => 'home', 'origin' => 'Home Page: Kailash & Treks']) }}" class="shi-btn btncol">Book Now</a>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="viewallblk">
                <a href="{{ route('tours.trekking') }}" class="shi-btn btncol">Explore Expeditions</a>
            </div>
        </div>
    </div>

    {{-- 5. Signature Cultural & Overland Tours (shikhar.com shi-toppackother UI) --}}
    <div class="shi-toppackother sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt"><span style="font-size: 80%;">{{ $homeSections['signature_tours']['title'] ?? 'Signature Cultural & Overland Tours' }}</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">{{ $homeSections['signature_tours']['subtitle'] ?? '' }}</span></div>

            <ul class="tourlist">
                @foreach($signatureTours as $tour)
                    <li @if($loop->iteration === 2) class="applytri" @endif>
                        <div class="tourinner">
                            <a href="{{ route('tours.show', $tour->slug) }}">
                                <img src="{{ asset($tour->image ?: 'img/Potala.webp') }}" alt="{{ $tour->short_title ?: $tour->title }}" />
                            </a>
                            <div class="shi-tourcontentblk">
                                <div class="shi-durationinner">{{ $tour->duration }}</div>
                                <div class="shi-theadinner"><a href="{{ route('tours.show', $tour->slug) }}">{{ $tour->short_title ?: $tour->title }}</a></div>
                                <p class="shi-textinner">{{ $tour->route ?: \Illuminate\Support\Str::limit($tour->highlights, 110) }}</p>
                                <a href="{{ route('contact', ['tour' => $tour->slug, 'source' => 'home', 'origin' => 'Home Page: Signature Tours']) }}" class="shi-btn btncol">Book Now</a>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="viewallblk">
                <a href="{{ route('tours.index') }}" class="shi-btn btncol">View All Packages</a>
            </div>
        </div>
    </div>

    {{-- 6. Why Travelers Choose Tibet Trekking Tour (shikhar.com shi-tourpackages UI) --}}
    <div class="shi-tourpackages" id="why-travel-with-us">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6"></div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 shi-padleft">
                    <div class="shi-tourheadtxt"><span style="font-size: 80%;">{{ $homeSections['why_choose_us']['title'] ?? 'Why Travelers Choose Tibet Trekking Tour' }}</span></div>
                    <div class="shi-subtourheadtxt"><span style="font-size: 70%;">{{ $homeSections['why_choose_us']['subtitle'] ?? '' }}</span></div>

                    <ul class="shi-stourtxt">
                        @php
                            $whyIcons = ['&#129517;', '&#127919;', '&#128196;', '&#9968;&#65039;', '&#128663;', '&#127760;'];
                        @endphp
                        @foreach($homeSections['why_choose_us']['items'] ?? [] as $idx => $whyItem)
                            <li>{!! $whyIcons[$idx % count($whyIcons)] !!} <strong>{{ $whyItem['title'] ?? '' }}</strong><br>{{ $whyItem['content'] ?? '' }}</li>
                        @endforeach
                    </ul>

                    <div class="shi-destibtnblk">
                        <a href="{{ route('tours.index') }}" class="shi-btn">View All Packages</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 7. Top Destinations / Discover Tibet's Sacred Regions (shikhar.com shi-destinationpkg UI) --}}
    <div class="shi-destinationpkg sec-slide-effect">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt"><span style="font-size: 80%;">{{ $homeSections['sacred_regions']['title'] ?? "Discover Tibet's Sacred Regions" }}</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">{{ $homeSections['sacred_regions']['subtitle'] ?? '' }}</span></div>

            <ul class="shi-destinationlist">
                @foreach($destinations->take(3) as $dest)
                    <li>
                        <div class="shi-destiblk">
                            <div class="shi-destiheading">
                                <a href="{{ route('tours.index', ['destination' => $dest->slug]) }}">{{ $dest->title }}</a>
                            </div>
                            <div class="imgblk">
                                <a href="{{ route('tours.index', ['destination' => $dest->slug]) }}">
                                    <img src="{{ asset($dest->image ?: 'img/Potala.webp') }}" alt="{{ $dest->title }}" />
                                </a>
                            </div>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $dest->description), 130) }}</p>
                            <div class="shi-stip">
                                <div class="blk"><a href="{{ route('tours.index', ['destination' => $dest->slug]) }}">View All Packages</a></div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="viewallblk">
                <a href="{{ route('destinations.index') }}" class="shi-btn btncol">View All Destinations</a>
            </div>
        </div>
    </div>

    {{-- 8. Our Best Services (shikhar.com shi-bestservices UI) --}}
    <div class="shi-bestservices sec-slide-effect" id="tibet-permit-guide">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt colyellow">{{ $homeSections['best_services']['title'] ?? 'Our Best Services' }}</div>
            <div class="shi-subheadtxt colwhite">{{ $homeSections['best_services']['subtitle'] ?? 'Seamless Ground Operations, Permits & Altitude Safety Across Tibet' }}</div>
            @php
                $bestServicesItems = $homeSections['best_services']['items'] ?? [];
                $bsHalf = (int) ceil(count($bestServicesItems) / 2);
                $bsCol1 = array_slice($bestServicesItems, 0, $bsHalf);
                $bsCol2 = array_slice($bestServicesItems, $bsHalf);
            @endphp
            <div class="row">
                <div class="col-sm-12 col-md-6 col-lg-6">
                    <ul class="shi-servicelist">
                        @foreach($bsCol1 as $svc)
                            <li>
                                <div class="shi-imgiconblk"><i class="fa {{ $svc['icon'] ?? 'fa-compass' }} fa-4x" aria-hidden="true"></i></div>
                                <div class="shi-txtrightblk">
                                    <div class="htxt">{{ $svc['title'] ?? '' }}</div>
                                    <p>{{ $svc['content'] ?? '' }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-6">
                    <ul class="shi-servicelist">
                        @foreach($bsCol2 as $svc)
                            <li>
                                <div class="shi-imgiconblk"><i class="fa {{ $svc['icon'] ?? 'fa-compass' }} fa-4x" aria-hidden="true"></i></div>
                                <div class="shi-txtrightblk">
                                    <div class="htxt">{{ $svc['title'] ?? '' }}</div>
                                    <p>{{ $svc['content'] ?? '' }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- 9. Customers Review (shikhar.com shi-customersreview UI) --}}
    <div id="testimonials" class="shi-customersreview sec-slide-effect">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt colyellow">{{ $homeSections['customers_review']['title'] ?? 'Customers Review' }}</div>
            <div class="shi-subheadtxt colwhite">{{ $homeSections['customers_review']['subtitle'] ?? 'Verified Experiences Across Tibet' }}</div>
            <div class="container-fluid bg-body-tertiary py-3">
                <div id="testimonialCarousel" class="carousel">
                    <div class="carousel-inner">
                        @foreach($homeTestimonials as $review)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <div class="card shadow-sm rounded-3">
                                    <div class="card-body">
                                        <p class="card-text">&ldquo;{{ strip_tags($review->quote) }}&rdquo;</p>
                                        <div class="d-flex align-items-center pt-2">
                                            <div>
                                                <h5 class="card-title fw-bold">{{ $review->author_name }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- 10. Quick Enquiry (shikhar.com shi-addressform UI) --}}
    <div id="quick-enquiry" class="shi-addressform sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt colyellow">{{ $homeSections['quick_enquiry']['title'] ?? 'Quick Enquiry' }}</div>
            @if(session('enquiry_success'))
                <div class="alert alert-success text-center mb-3">{{ session('enquiry_success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger text-center mb-3">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="post" action="{{ route('enquiry.store') }}" name="quickform" autocomplete="off" role="form" id="quickform">
                @csrf
                <input type="hidden" name="source" value="quick_enquiry" />
                <ul class="shi-quickform">
                    <li>
                        <div class="shi-frm">
                            <input type="text" name="full_name" id="fullname" placeholder="Enter Your Name" class="form-control" value="{{ old('full_name') }}" required="required" />
                        </div>
                        <div class="shi-frm">
                            <input type="email" value="{{ old('email') }}" id="txtEmail" name="email" placeholder="Enter Your Email" class="form-control" autocomplete="off" required="required" />
                        </div>
                    </li>
                    <li>
                        <div class="shi-frm">
                            <input minlength="7" maxlength="15" id="txtMobile" type="text" name="phone" class="form-control" placeholder="Enter Your Mobile" value="{{ old('phone') }}" onkeypress="return isNumber(event)" autocomplete="off" required="required" />
                        </div>
                        <div class="shi-frm">
                            <select name="country" id="country" class="form-control" required="required">
                                <option value="" @selected(!old('country'))>Select Your Country</option>
                                @foreach(['Australia', 'Canada', 'France', 'Germany', 'India', 'Japan', 'Nepal', 'Singapore', 'United Kingdom', 'United States'] as $cName)
                                    <option value="{{ $cName }}" @selected(old('country') === $cName)>{{ $cName }}</option>
                                @endforeach
                            </select>
                        </div>
                    </li>
                    <li>
                        <textarea class="form-control" id="txt_box" maxlength="250" rows="4" placeholder="Enter Your Query" name="message" required="required">{{ old('message') }}</textarea>
                    </li>
                    <li>
                        <input type="submit" id="submit-btn" name="submit" value="Submit" class="shi-btn" />
                    </li>
                </ul>
            </form>
        </div>
    </div>

    {{-- 11. Contact & Social Strip (shikhar.com shi-addresscolor UI) --}}
    <div class="shi-addresscolor">
        <div class="shi-addressicon"><i class="fa fa-map-marker fa-5x" aria-hidden="true"></i></div>

        <div class="container">
            <ul class="shi-contactlist">
                <li>
                    <div class="imgicon"><img src="https://www.shikhar.com/images/icons/email.png" alt="Email" /></div>
                    <div class="shi-contactdetail">
                        <span>Email</span>
                        <a href="mailto:{{ $siteSettings['contact_email'] ?? 'info@tibettrekkingtour.com' }}">{{ $siteSettings['contact_email'] ?? 'info@tibettrekkingtour.com' }}</a><br />
                    </div>
                </li>

                <li>
                    <div class="imgicon"><img src="https://www.shikhar.com/images/icons/mobile.png" alt="Call Us" /></div>
                    <div class="shi-contactdetail">
                        <span>Call Us</span>
                        {{ $siteSettings['contact_phone'] ?? '+977 1 555 0198' }}
                    </div>
                </li>

                <li>
                    <div class="imgicon"><img src="https://www.shikhar.com/images/icons/maps.png" alt="Address" /></div>
                    <div class="shi-contactdetail">
                        <span>Address</span>
                        {{ $siteSettings['lhasa_address'] ?? 'Barkhor East Road, Lhasa' }} &bull; {{ $siteSettings['kathmandu_address'] ?? 'Thamel Marg, Kathmandu' }}
                    </div>
                </li>
            </ul>

            <div class="setblk">
                <div class="rhead">Customer Review</div>
                <ul class="stbnlik">
                    <li><a href="{{ $siteSettings['trustpilot_url'] ?? '#' }}">Trustpilot</a></li>
                    <li>|</li>
                    <li><a href="{{ $siteSettings['tripadvisor_url'] ?? route('testimonials.show', 'tripadvisor-review') }}">Tripadvisor</a></li>
                    <li>|</li>
                    <li><a href="{{ $siteSettings['google_reviews_url'] ?? '#' }}">Google Reviews</a></li>
                </ul>
            </div>
        </div>

        <ul class="shi-btmsocal">
            <li><a href="{{ $siteSettings['facebook_url'] ?? '#' }}"><i class="fa fa-facebook fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="{{ $siteSettings['instagram_url'] ?? '#' }}"><i class="fa fa-instagram fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="{{ $siteSettings['twitter_url'] ?? '#' }}"><i class="fa fa-twitter fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="{{ $siteSettings['youtube_url'] ?? '#' }}"><i class="fa fa-youtube fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="{{ $whatsappHref }}"><i class="fa fa-whatsapp fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="mailto:{{ $siteSettings['contact_email'] ?? 'info@tibettrekkingtour.com' }}"><i class="fa fa-envelope fa-lg" aria-hidden="true"></i></a></li>
        </ul>
    </div>

@endsection

@push('scripts')
    <script>
        var mySwiper = new Swiper('.newslide .swiper-container', {
            loop: true,
            autoplay: {
                delay: 8500,
                speed: 1200,
                disableOnInteraction: true,
                watchSlidesProgress: true,
                watchVisibility: true
            },
            pagination: {
                el: '.newslide .swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.newslide .swiper-button-next',
                prevEl: '.newslide .swiper-button-prev'
            }
        });

        $('.newslide .swiper-container').on('mouseenter', function() {
            if (mySwiper.autoplay) mySwiper.autoplay.stop();
        });
        $('.newslide .swiper-container').on('mouseleave', function() {
            if (mySwiper.autoplay) mySwiper.autoplay.start();
        });

        var mySwiperPopup = new Swiper('.popupsliderblk .swiper-container', {
            slidesPerView: 1,
            spaceBetween: 10,
            loop: true,
            autoplay: {
                delay: 2500,
                speed: 1200,
                disableOnInteraction: false,
                watchSlidesProgress: true,
                watchVisibility: true
            },
            pagination: {
                el: '.popupsliderblk .swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.popupsliderblk .swiper-button-next',
                prevEl: '.popupsliderblk .swiper-button-prev'
            },
            keyboard: {
                enabled: true,
                onlyInViewport: false
            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 15
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 40
                },
                1024: {
                    slidesPerView: 5,
                    spaceBetween: 10
                }
            }
        });

        $(".popupsliderblk .swiper-container").hover(function() {
            mySwiperPopup.autoplay.stop();
        }, function() {
            mySwiperPopup.autoplay.start();
        });

        const multipleItemCarousel = document.querySelector("#testimonialCarousel");
        if (multipleItemCarousel) {
            if (window.matchMedia("(min-width:576px)").matches) {
                var carouselWidth = $(".carousel-inner")[0].scrollWidth;
                var cardWidth = $(".carousel-item").width();
                var scrollPosition = 0;

                $(".carousel-control-next").on("click", function() {
                    if (scrollPosition < carouselWidth - cardWidth * 3) {
                        scrollPosition = scrollPosition + cardWidth;
                        $(".carousel-inner").animate({ scrollLeft: scrollPosition }, 800);
                    }
                });
                $(".carousel-control-prev").on("click", function() {
                    if (scrollPosition > 0) {
                        scrollPosition = scrollPosition - cardWidth;
                        $(".carousel-inner").animate({ scrollLeft: scrollPosition }, 800);
                    }
                });
            } else {
                $(multipleItemCarousel).addClass("slide");
            }
        }

        // Interconnected (cascading) Find a Tour dropdowns: Theme -> Destination -> Days
        (function() {
            var matrix = @json($searchMatrix ?? []);
            var allDestinations = @json($destinations->map(fn ($d) => ['slug' => $d->slug, 'title' => $d->title])->values()->all());
            var themeEl = document.getElementById('theme_id');
            var destEl = document.getElementById('page_id');
            var daysEl = document.getElementById('days');
            if (!themeEl || !destEl || !daysEl) return;

            var dayRanges = [
                { val: '1-4', label: '1 – 4 Days', match: function(d) { return d <= 4; } },
                { val: '4-6', label: '4 – 6 Days', match: function(d) { return d >= 4 && d <= 6; } },
                { val: '7-10', label: '7 – 10 Days', match: function(d) { return d >= 7 && d <= 10; } },
                { val: '11-15', label: '11 – 15 Days', match: function(d) { return d >= 11 && d <= 15; } },
                { val: '16+', label: '16+ Days', match: function(d) { return d >= 16; } }
            ];

            function filterTours(themeSlug, destSlug) {
                return matrix.filter(function(t) {
                    if (themeSlug && t.theme !== themeSlug) return false;
                    if (destSlug && (!Array.isArray(t.destinations) || t.destinations.indexOf(destSlug) === -1)) return false;
                    return true;
                });
            }

            function syncDestinations() {
                var themeSlug = themeEl.value;
                var prevDest = destEl.value;
                var matching = filterTours(themeSlug, '');
                var allowedSlugs = {};
                matching.forEach(function(t) {
                    (t.destinations || []).forEach(function(s) { allowedSlugs[s] = true; });
                });

                var list = themeSlug
                    ? allDestinations.filter(function(d) { return !!allowedSlugs[d.slug]; })
                    : allDestinations;

                destEl.innerHTML = '';
                var defOpt = document.createElement('option');
                defOpt.value = '';
                defOpt.textContent = list.length ? 'Select Destination' : 'No Destinations for Theme';
                destEl.appendChild(defOpt);

                var stillValid = false;
                list.forEach(function(d) {
                    var opt = document.createElement('option');
                    opt.value = d.slug;
                    opt.textContent = d.title;
                    if (d.slug === prevDest) {
                        opt.selected = true;
                        stillValid = true;
                    }
                    destEl.appendChild(opt);
                });
                if (!stillValid) destEl.value = '';
            }

            function syncDays() {
                var matching = filterTours(themeEl.value, destEl.value);
                var prevDays = daysEl.value;

                daysEl.innerHTML = '';
                var defOpt = document.createElement('option');
                defOpt.value = '';
                defOpt.textContent = 'Select Days';
                daysEl.appendChild(defOpt);

                var stillValid = false;
                dayRanges.forEach(function(r) {
                    var hasAny = matching.some(function(t) { return r.match(t.days || 0); });
                    if (!hasAny && (themeEl.value || destEl.value)) return;
                    var opt = document.createElement('option');
                    opt.value = r.val;
                    opt.textContent = r.label;
                    if (r.val === prevDays) {
                        opt.selected = true;
                        stillValid = true;
                    }
                    daysEl.appendChild(opt);
                });
                if (!stillValid) daysEl.value = '';
            }

            themeEl.addEventListener('change', function() {
                syncDestinations();
                syncDays();
            });
            destEl.addEventListener('change', syncDays);
        })();
    </script>
@endpush
