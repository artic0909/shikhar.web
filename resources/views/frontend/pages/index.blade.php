@extends('frontend.layouts.app')

@section('hero')
    <div class="newslide">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide" style="background-image:url({{ asset('img/hero1.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Journey Across the Roof of the World</div>
                        <div class="subhead1">Handcrafted Tibet Cultural Tours &amp; Himalayan Expeditions</div>
                        <div class="ptxt">Lhasa &bull; Shigatse &bull; Everest North Base Camp &bull; Full Tibet Permit Support</div>
                        <div class="sbtns"><a href="#">Plan Your Tibet Trip</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/hero2.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Mount Kailash &amp; Lake Manasarovar Yatra</div>
                        <div class="subhead1">Walk the Sacred 52-km Himalayan Kora</div>
                        <div class="ptxt">Guided Pilgrimages with Medical Oxygen, Experienced Sherpa Support &amp; Private 4x4 Fleet</div>
                        <div class="sbtns"><a href="#">Explore Kailash Routes</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/hero3.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Everest North Face &amp; Rongbuk Valley</div>
                        <div class="subhead1">Cross Turquoise Alpine Lakes &amp; 5,000m Passes</div>
                        <div class="ptxt">Overland Departures from Lhasa and Kathmandu Along the Scenic Friendship Highway</div>
                        <div class="sbtns"><a href="#">View Overland Tours</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/hero4.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Timeless Monasteries &amp; Living Traditions</div>
                        <div class="subhead1">Discover Potala Palace, Jokhang &amp; Sera Monastic Debates</div>
                        <div class="ptxt">Native Tibetan Guides &amp; Acclimatization-First Itineraries Tailored to Your Pace</div>
                        <div class="sbtns"><a href="#">Discover Cultural Tours</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/hero5.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Sacred Alpine Lakes &amp; Mountain Passes</div>
                        <div class="subhead1">Namtso Heavenly Lake &amp; Yamdrok Turquoise Waters</div>
                        <div class="ptxt">Private 4WD Overland Journeys Through Tibet&rsquo;s Most Scenic High-Altitude Valleys</div>
                        <div class="sbtns"><a href="#">Explore Lake Routes</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/hero6.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Ganden to Samye &amp; Himalayan Treks</div>
                        <div class="subhead1">Walk Ancient Pilgrim Trails Across the Tibetan Plateau</div>
                        <div class="ptxt">Full Camp Logistics, Yak Support &amp; Acclimatization-Smart Trekking Routes</div>
                        <div class="sbtns"><a href="{{ route('tours.trekking') }}">View Trekking Tours</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/Potala.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Potala Palace &amp; Lhasa Heritage</div>
                        <div class="subhead1">Heart of Tibetan Culture &amp; Spiritual History</div>
                        <div class="ptxt">Gentle Acclimatization Walks &bull; Jokhang Temple &bull; Barkhor Kora</div>
                        <div class="sbtns"><a href="{{ route('tours.show', 'lhasa-easy-hikes') }}">View Lhasa Tours</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/' . rawurlencode('mteverest .webp')) }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Mount Everest North Base Camp</div>
                        <div class="subhead1">Rongbuk Monastery &amp; High Himalayan Panoramas</div>
                        <div class="ptxt">7-Day Shigatse Loop &amp; Overland Crossings to 5,200m</div>
                        <div class="sbtns"><a href="{{ route('tours.show', 'everest-base-camp-shigatse-loop') }}">View Everest Tour</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/Yamdorklake.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Yamdrok Yumtso Holy Lake</div>
                        <div class="subhead1">Turquoise Waters &amp; Scenic Ridge Viewpoints</div>
                        <div class="ptxt">4-Day Lakeside Circuit Walk &amp; Gyantse Pelkor Chode</div>
                        <div class="sbtns"><a href="{{ route('tours.show', 'yamdrok-lake-circuit-walk') }}">View Yamdrok Walk</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/Namtsolake.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Namtso Heavenly Lake Trek</div>
                        <div class="subhead1">Damxung Alpine Meadows &amp; Tashi Dor Peninsula</div>
                        <div class="ptxt">6-Day High-Altitude Sacred Lake Expedition</div>
                        <div class="sbtns"><a href="{{ route('tours.show', 'namtso-lake-trek') }}">View Namtso Trek</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/Nyingchi.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Nyingchi Forest &amp; Lake Trails</div>
                        <div class="subhead1">Basongcuo Lake &amp; Great Cypress Reserve</div>
                        <div class="ptxt">Mild-Altitude Green Valleys &amp; Yarlung Tsangpo Canyon</div>
                        <div class="sbtns"><a href="{{ route('tours.show', 'nyingchi-forest-lake-trails') }}">View Nyingchi Trails</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/TashiLhunpomonastery.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Tashilhunpo &amp; Yarlung Heritage</div>
                        <div class="subhead1">Ancient Monasteries &amp; Canyon Trails</div>
                        <div class="ptxt">Curated Cultural Routes Across Shigatse, Gyantse &amp; Tsedang</div>
                        <div class="sbtns"><a href="{{ route('tours.special') }}">View Cultural Routes</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/labrang-monastey.webp') }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Monastery Circuits &amp; Pilgrimages</div>
                        <div class="subhead1">Walk Ancient Pilgrim Paths with Local Tibetan Guides</div>
                        <div class="ptxt">Authentic Encounters &bull; All Tibet Travel Permits Included</div>
                        <div class="sbtns"><a href="{{ route('tours.index') }}">Explore All Tours</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url({{ asset('img/' . rawurlencode('Tibetannomad .webp')) }});">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Highland Nomads &amp; Grand Circuits</div>
                        <div class="subhead1">12-Day Grand Tibet Trekking &amp; Overland Journey</div>
                        <div class="ptxt">Ganden&ndash;Samye &bull; Namtso &bull; Yamdrok &bull; Everest &bull; Nyingchi</div>
                        <div class="sbtns"><a href="{{ route('tours.show', 'grand-tibet-trekking-circuit') }}">View Grand Circuit</a></div>
                    </div>
                </div>
            </div>

            <div class="swiper-pagination swiper-pagination-white"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
@endsection

@section('content')
    {{-- 1. Find a Tour Search Bar (shikhar.com UI) --}}
    <div class="shi-searchbg sec-slide-effect">
        <div class="container">
            <form name="formnewsearch" method="post" action="#" onsubmit="return false;">
                <ul class="shi-serblk">
                    <li class="shi-seahead">Find a Tour</li>
                    <li>
                        <select class="form-control" name="theme_id" id="theme_id">
                            <option value="0">Select Theme</option>
                            <option value="1">Cultural &amp; Monastery Tours</option>
                            <option value="2">Mount Kailash Pilgrimage</option>
                            <option value="3">Everest North Base Camp</option>
                            <option value="4">Overland 4x4 Expeditions</option>
                            <option value="5">High-Altitude Trekking</option>
                            <option value="6">Saga Dawa Festival Tours</option>
                            <option value="7">Photography Expeditions</option>
                            <option value="8">Qinghai-Tibet Sky Train</option>
                        </select>
                    </li>
                    <li>
                        <select class="form-control" name="page_id" id="page_id">
                            <option value="0">Select Destination</option>
                            <option value="1">Lhasa Valley</option>
                            <option value="2">Mount Kailash &amp; Ngari</option>
                            <option value="3">Everest North Camp</option>
                            <option value="4">Shigatse &amp; Gyantse</option>
                            <option value="5">Namtso Heavenly Lake</option>
                            <option value="6">Nyingchi &amp; Eastern Tibet</option>
                            <option value="7">Kathmandu to Lhasa</option>
                        </select>
                    </li>
                    <li>
                        <select class="form-control" id="days" name="days">
                            <option value="0">Select Days</option>
                            <option value="1">4 &ndash; 6 Days</option>
                            <option value="2">7 &ndash; 10 Days</option>
                            <option value="3">11 &ndash; 15 Days</option>
                            <option value="4">16+ Days</option>
                        </select>
                    </li>
                    <li>
                        <select class="form-control" name="destination_of_month_id" id="destination_of_month_id">
                            <option value="0">Select Month</option>
                            <option value="4">April</option>
                            <option value="5">May</option>
                            <option value="6">June</option>
                            <option value="7">July</option>
                            <option value="8">August</option>
                            <option value="9">September</option>
                            <option value="10">October</option>
                        </select>
                    </li>
                    <li>
                        <input name="searchbtn" id="searchbtn" type="submit" value="Search" class="shi-btn" />
                    </li>
                </ul>
            </form>
        </div>
    </div>

    {{-- 2. Travel That Matches Your Spirit (shikhar.com UI) --}}
    <div class="shi-toppacknew sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt">Travel That Matches Your Spirit</div>
            <div class="shi-subheadtxt">Whether you seek sacred pilgrimage, high-altitude trails, or ancient monastic heritage &ndash; we craft your route</div>

            <div class="row martop40">
                <div class="popupsliderblk">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="{{ route('tours.kailash') }}">
                                        <div class="overleynew">
                                            <div class="thhead">Sacred Kailash Kora</div>
                                        </div>
                                        <img src="{{ asset('img/' . rawurlencode('mteverest .webp')) }}" alt="Sacred Kailash Kora" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="{{ route('tours.special') }}">
                                        <div class="overleynew">
                                            <div class="thhead">Monastery &amp; Heritage</div>
                                        </div>
                                        <img src="{{ asset('img/Potala.webp') }}" alt="Monastery & Heritage" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="{{ route('tours.overland') }}">
                                        <div class="overleynew">
                                            <div class="thhead">Overland 4x4 Routes</div>
                                        </div>
                                        <img src="{{ asset('img/' . rawurlencode('Tibetannomad .webp')) }}" alt="Overland 4x4 Routes" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="{{ route('tours.trekking') }}">
                                        <div class="overleynew">
                                            <div class="thhead">High-Altitude Treks</div>
                                        </div>
                                        <img src="{{ asset('img/TashiLhunpomonastery.webp') }}" alt="High-Altitude Treks" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="{{ route('themes.index') }}">
                                        <div class="overleynew">
                                            <div class="thhead">Photography Expeditions</div>
                                        </div>
                                        <img src="{{ asset('img/Nyingchi.webp') }}" alt="Photography Expeditions" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="{{ route('tours.index', ['destination' => 'yamdrok-gyantse']) }}">
                                        <div class="overleynew">
                                            <div class="thhead">Alpine Lakes &amp; Passes</div>
                                        </div>
                                        <img src="{{ asset('img/Yamdorklake.webp') }}" alt="Alpine Lakes & Passes" />
                                    </a>
                                </div>
                            </div>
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
            <div class="shi-headtxt"><span style="font-size: 80%;">Featured Tibet &amp; Himalayan Tours</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Handpicked plateau circuits with private 4x4 transport, local Tibetan guides, and all permits included.</span></div>

            <ul class="tourlist">
                <li>
                    <div class="tourinner">
                        <a href="{{ route('tours.show', 'lhasa-easy-hikes') }}">
                            <img src="{{ asset('img/Potala.webp') }}" alt="Lhasa Heritage & Yamdrok Explorer" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">6 Days / 5 Nights</div>
                            <div class="shi-theadinner"><a href="{{ route('tours.show', 'lhasa-easy-hikes') }}">Lhasa Heritage &amp; Yamdrok Explorer</a></div>
                            <p class="shi-textinner">Potala Palace &rarr; Jokhang Temple &rarr; Sera Monastery &rarr; Yamdrok Turquoise Lake &rarr; Karola Glacier</p>
                            <a href="{{ route('tours.show', 'lhasa-easy-hikes') }}" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="{{ route('tours.show', 'everest-base-camp-shigatse-loop') }}">
                            <img src="{{ asset('img/' . rawurlencode('mteverest .webp')) }}" alt="Trans-Himalayan Kathmandu to Lhasa" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">9 Days / 8 Nights</div>
                            <div class="shi-theadinner"><a href="{{ route('tours.show', 'everest-base-camp-shigatse-loop') }}">Trans-Himalayan Kathmandu to Lhasa</a></div>
                            <p class="shi-textinner">Kathmandu &rarr; Gyirong Valley &rarr; Tingri &rarr; Everest Base Camp &rarr; Shigatse &rarr; Lhasa</p>
                            <a href="{{ route('tours.show', 'everest-base-camp-shigatse-loop') }}" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="{{ route('tours.show', 'namtso-lake-trek') }}">
                            <img src="{{ asset('img/Namtsolake.webp') }}" alt="Namtso Lake & Ganden Trail" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">7 Days / 6 Nights</div>
                            <div class="shi-theadinner"><a href="{{ route('tours.show', 'namtso-lake-trek') }}">Namtso Heavenly Lake &amp; Ganden Trail</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Ganden Monastery Kora &rarr; Yangpachen Hot Springs &rarr; Namtso Lake Shore</p>
                            <a href="{{ route('tours.show', 'namtso-lake-trek') }}" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    {{-- 4. Kailash Yatra & High-Altitude Treks (shikhar.com shi-toppack UI) --}}
    <div class="shi-toppack sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt"><span style="font-size: 80%;">Kailash Yatra &amp; High-Altitude Treks</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Guided expeditions across remote valleys and sacred mountain passes led by veteran Tibetan crews</span></div>

            <ul class="tourlist">
                <li>
                    <div class="tourinner">
                        <a href="{{ route('tours.show', 'mount-kailash-kora-pilgrimage-trek') }}">
                            <img src="{{ asset('img/' . rawurlencode('Tibetannomad .webp')) }}" alt="Mount Kailash Kora" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">9 Days / 8 Nights</div>
                            <div class="shi-theadinner"><a href="{{ route('tours.show', 'mount-kailash-kora-pilgrimage-trek') }}">Mount Kailash &amp; Manasarovar Kora</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Shigatse &rarr; Saga &rarr; Lake Manasarovar &rarr; Darchen &rarr; 3-Day Kailash Parikrama</p>
                            <a href="{{ route('tours.show', 'mount-kailash-kora-pilgrimage-trek') }}" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li class="applytri">
                    <div class="tourinner">
                        <a href="{{ route('tours.show', 'ganden-to-samye-valley-trek') }}">
                            <img src="{{ asset('img/labrang-monastey.webp') }}" alt="Ganden to Samye Trek" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">5 Days / 4 Nights</div>
                            <div class="shi-theadinner"><a href="{{ route('tours.show', 'ganden-to-samye-valley-trek') }}">Ganden to Samye Monastery Trek</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Ganden Monastery &rarr; High Pass &rarr; Samye &rarr; Tsedang</p>
                            <a href="{{ route('tours.show', 'ganden-to-samye-valley-trek') }}" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="{{ route('tours.show', 'grand-tibet-trekking-circuit') }}">
                            <img src="{{ asset('img/' . rawurlencode('mteverest .webp')) }}" alt="Grand Tibet Trekking Circuit" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">12 Days / 11 Nights</div>
                            <div class="shi-theadinner"><a href="{{ route('tours.show', 'grand-tibet-trekking-circuit') }}">Grand Tibet Trekking Circuit</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Ganden&ndash;Samye &rarr; Namtso &rarr; Yamdrok &rarr; Shigatse &rarr; EBC &rarr; Nyingchi</p>
                            <a href="{{ route('tours.show', 'grand-tibet-trekking-circuit') }}" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
            </ul>

            <div class="viewallblk">
                <a href="#" class="shi-btn btncol">Explore Expeditions</a>
            </div>
        </div>
    </div>

    {{-- 5. Signature Cultural & Overland Tours (shikhar.com shi-toppackother UI) --}}
    <div class="shi-toppackother sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt"><span style="font-size: 80%;">Signature Cultural &amp; Overland Tours</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Immersive routes through ancient Tibetan valleys, sky-train corridors, and alpine forests</span></div>

            <ul class="tourlist">
                <li>
                    <div class="tourinner">
                        <a href="{{ route('tours.show', 'nyingchi-forest-lake-trails') }}">
                            <img src="{{ asset('img/Nyingchi.webp') }}" alt="Nyingchi & Basum Tso" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">5 Days / 4 Nights</div>
                            <div class="shi-theadinner"><a href="{{ route('tours.show', 'nyingchi-forest-lake-trails') }}">Nyingchi Forests &amp; Basongcuo Lake</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Nyingchi &rarr; Basongcuo Lake &rarr; Great Cypress Reserve &rarr; Lhasa</p>
                            <a href="{{ route('tours.show', 'nyingchi-forest-lake-trails') }}" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li class="applytri">
                    <div class="tourinner">
                        <a href="{{ route('tours.show', 'yarlung-tsangpo-canyon-hike') }}">
                            <img src="{{ asset('img/TashiLhunpomonastery.webp') }}" alt="Yarlung Tsangpo Canyon Hike" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">6 Days / 5 Nights</div>
                            <div class="shi-theadinner"><a href="{{ route('tours.show', 'yarlung-tsangpo-canyon-hike') }}">Yarlung Tsangpo Canyon &amp; Samye</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Nyingchi &rarr; Yarlung Tsangpo Canyon &rarr; Gyatsa &rarr; Tsedang</p>
                            <a href="{{ route('tours.show', 'yarlung-tsangpo-canyon-hike') }}" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="{{ route('tours.show', 'yamdrok-lake-circuit-walk') }}">
                            <img src="{{ asset('img/Yamdorklake.webp') }}" alt="Yamdrok Lake Circuit Walk" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">4 Days / 3 Nights</div>
                            <div class="shi-theadinner"><a href="{{ route('tours.show', 'yamdrok-lake-circuit-walk') }}">Yamdrok Lake Circuit &amp; Gyantse</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Yamdrok Lake &rarr; Pelkor Chode Monastery &rarr; Lhasa</p>
                            <a href="{{ route('tours.show', 'yamdrok-lake-circuit-walk') }}" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
            </ul>

            <div class="viewallblk">
                <a href="#" class="shi-btn btncol">View All Packages</a>
            </div>
        </div>
    </div>

    {{-- 6. Why Travelers Choose Tibet Trekking Tour (shikhar.com shi-tourpackages UI) --}}
    <div class="shi-tourpackages" id="why-travel-with-us">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6"></div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 shi-padleft">
                    <div class="shi-tourheadtxt"><span style="font-size: 80%;">Why Travelers Choose Tibet Trekking Tour</span></div>
                    <div class="shi-subtourheadtxt"><span style="font-size: 70%;">Locally owned Lhasa operator &ndash; licensed guides, transparent pricing, and altitude-first care</span></div>

                    <ul class="shi-stourtxt">
                        <li>&#129517; <strong>Direct Local Lhasa Operator</strong><br>No third-party middlemen or hidden markups &ndash; direct service from start to finish.</li>
                        <li>&#127919; <strong>Licensed Native Tibetan Guides</strong><br>Fluent English-speaking guides with deep knowledge of monasteries, rituals &amp; culture.</li>
                        <li>&#128196; <strong>Official Tibet &amp; Border Permits</strong><br>Tibet Travel Permits and Alien&rsquo;s Travel Permits handled in-house (15&ndash;20 working days).</li>
                        <li>&#9968;&#65039; <strong>Altitude-First Safety Protocol</strong><br>Gradual acclimatisation routes, pulse oximeters, first-aid kits &amp; emergency oxygen.</li>
                        <li>&#128663; <strong>Experienced Highland Drivers</strong><br>Careful plateau drivers and well-maintained 4WD Land Cruisers &amp; tourist coaches.</li>
                        <li>&#127760; <strong>24-Hour Local Support</strong><br>Round-the-clock assistance from our Lhasa team throughout your stay in Tibet.</li>
                    </ul>

                    <div class="shi-destibtnblk">
                        <a href="#" class="shi-btn">View All Packages</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 7. Top Destinations / Discover Tibet's Sacred Regions (shikhar.com shi-destinationpkg UI) --}}
    <div class="shi-destinationpkg sec-slide-effect">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt"><span style="font-size: 80%;">Discover Tibet&rsquo;s Sacred Regions</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Thoughtfully paced routes blending spiritual depth, alpine scenery, and warm Tibetan hospitality</span></div>

            <ul class="shi-destinationlist">
                <li>
                    <div class="shi-destiblk">
                        <div class="shi-destiheading">
                            <a href="{{ route('tours.index', ['destination' => 'lhasa']) }}">Lhasa &amp; Potala</a>
                        </div>
                        <div class="imgblk">
                            <a href="{{ route('tours.index', ['destination' => 'lhasa']) }}">
                                <img src="{{ asset('img/Potala.webp') }}" alt="Lhasa & Potala" />
                            </a>
                        </div>
                        <p>Explore the iconic Potala Palace, Jokhang Temple, and vibrant Barkhor pilgrim circuit in the cultural heart of Tibet...</p>
                        <div class="shi-stip">
                            <div class="blk"><a href="{{ route('tours.index', ['destination' => 'lhasa']) }}">View All Packages</a></div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="shi-destiblk">
                        <div class="shi-destiheading">
                            <a href="{{ route('tours.index', ['destination' => 'mount-kailash']) }}">Mount Kailash</a>
                        </div>
                        <div class="imgblk">
                            <a href="{{ route('tours.index', ['destination' => 'mount-kailash']) }}">
                                <img src="{{ asset('img/Namtsolake.webp') }}" alt="Mount Kailash" />
                            </a>
                        </div>
                        <p>Embark on the sacred 52-km parikrama around Mount Kailash and reflect beside the tranquil shores of Lake Manasarovar...</p>
                        <div class="shi-stip">
                            <div class="blk"><a href="{{ route('tours.index', ['destination' => 'mount-kailash']) }}">View All Packages</a></div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="shi-destiblk">
                        <div class="shi-destiheading">
                            <a href="{{ route('tours.index', ['destination' => 'everest-shigatse']) }}">Everest North Camp</a>
                        </div>
                        <div class="imgblk">
                            <a href="{{ route('tours.index', ['destination' => 'everest-shigatse']) }}">
                                <img src="{{ asset('img/' . rawurlencode('mteverest .webp')) }}" alt="Everest North Camp" />
                            </a>
                        </div>
                        <p>Drive across sweeping Himalayan passes to Rongbuk Monastery and witness sunrise over the towering north face of Everest...</p>
                        <div class="shi-stip">
                            <div class="blk"><a href="{{ route('tours.index', ['destination' => 'everest-shigatse']) }}">View All Packages</a></div>
                        </div>
                    </div>
                </li>
            </ul>

            <div class="viewallblk">
                <a href="#" class="shi-btn btncol">View All Destinations</a>
            </div>
        </div>
    </div>

    {{-- 8. Our Best Services (shikhar.com shi-bestservices UI) --}}
    <div class="shi-bestservices sec-slide-effect" id="tibet-permit-guide">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt colyellow">Our Best Services</div>
            <div class="shi-subheadtxt colwhite">Seamless Ground Operations, Permits &amp; Altitude Safety Across Tibet</div>
            <div class="row">
                <div class="col-sm-12 col-md-6 col-lg-6">
                    <ul class="shi-servicelist">
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-file-text-o fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Official Tibet Travel Permits</div>
                                <p>Complete processing of Tibet Travel Permits and Alien&rsquo;s Travel Permits for Everest Base Camp, Mount Kailash, and Ngari (15&ndash;20 working days).</p>
                            </div>
                        </li>
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-car fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Private 4x4 Overland Fleet</div>
                                <p>High-altitude-ready Land Cruisers and tourist vehicles with experienced plateau drivers for smooth mountain crossings.</p>
                            </div>
                        </li>
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-users fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Licensed Native Tibetan Guides</div>
                                <p>Fluent English-speaking local professionals sharing authentic monastery history, Buddhist philosophy, and hidden valley trails.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-6">
                    <ul class="shi-servicelist">
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-train fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Qinghai-Tibet Sky Train</div>
                                <p>Confirmed soft-sleeper rail tickets from Xining, Chengdu, or Beijing into Lhasa along the world&rsquo;s highest railway.</p>
                            </div>
                        </li>
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-medkit fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Altitude &amp; Oxygen Safety Care</div>
                                <p>Gradual acclimatisation itineraries, daily guide monitoring, first-aid kits, pulse oximeters, and emergency oxygen in every vehicle.</p>
                            </div>
                        </li>
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-phone fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">24-Hour Local Lhasa Support</div>
                                <p>Round-the-clock assistance from our Lhasa team for route adjustments, hotel support, and responsible community travel.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- 9. Customers Review (shikhar.com shi-customersreview UI) --}}
    <div id="testimonials" class="shi-customersreview sec-slide-effect">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt colyellow">Customers Review</div>
            <div class="shi-subheadtxt colwhite">Verified Experiences Across Tibet</div>
            <div class="container-fluid bg-body-tertiary py-3">
                <div id="testimonialCarousel" class="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="card shadow-sm rounded-3">
                                <div class="card-body">
                                    <p class="card-text">&ldquo;Our permits arrived on schedule, and our guide Tenzin made every monastery in Lhasa come alive. Watching sunrise over Everest North Base Camp was unforgettable.&rdquo;</p>
                                    <div class="d-flex align-items-center pt-2">
                                        <div>
                                            <h5 class="card-title fw-bold">Elena Rostova</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="card shadow-sm rounded-3">
                                <div class="card-body">
                                    <p class="card-text">&ldquo;Completing the 3-day Mount Kailash kora at 5,630m felt safe and deeply spiritual thanks to the crew&rsquo;s acclimatization schedule, warm meals, and constant oxygen checks.&rdquo;</p>
                                    <div class="d-flex align-items-center pt-2">
                                        <div>
                                            <h5 class="card-title fw-bold">Arvind &amp; Meera Nair</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="card shadow-sm rounded-3">
                                <div class="card-body">
                                    <p class="card-text">&ldquo;The overland drive from Kathmandu to Lhasa was seamlessly organized at the Gyirong border. Clean vehicles, knowledgeable drivers, and zero hidden costs.&rdquo;</p>
                                    <div class="d-flex align-items-center pt-2">
                                        <div>
                                            <h5 class="card-title fw-bold">Marcus Lindqvist</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="card shadow-sm rounded-3">
                                <div class="card-body">
                                    <p class="card-text">&ldquo;Namtso Lake and Yamdrok Lake looked surreal in October. Thank you Tibet Trekking Tour for crafting a relaxed itinerary that gave us plenty of time to acclimatize.&rdquo;</p>
                                    <div class="d-flex align-items-center pt-2">
                                        <div>
                                            <h5 class="card-title fw-bold">Claire Beaumont</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
    <div class="shi-addressform sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt colyellow">Quick Enquiry</div>
            <form method="post" action="#" name="quickform" autocomplete="off" role="form" id="quickform" onsubmit="return false;">
                <ul class="shi-quickform">
                    <li>
                        <div class="shi-frm">
                            <input type="text" name="fullname" id="fullname" placeholder="Enter Your Name" class="form-control" value="" required="required" />
                        </div>
                        <div class="shi-frm">
                            <input type="email" value="" id="txtEmail" name="txtEmail" placeholder="Enter Your Email" class="form-control" autocomplete="off" required="required" />
                        </div>
                    </li>
                    <li>
                        <div class="shi-frm">
                            <input minlength="7" maxlength="15" id="txtMobile" type="text" name="txtMobile" class="form-control" placeholder="Enter Your Mobile" onkeypress="return isNumber(event)" autocomplete="off" required="required" />
                        </div>
                        <div class="shi-frm">
                            <select name="country" id="country" class="form-control" required="required">
                                <option selected="" value="">Select Your Country</option>
                                <option value="Australia">Australia</option>
                                <option value="Canada">Canada</option>
                                <option value="France">France</option>
                                <option value="Germany">Germany</option>
                                <option value="India">India</option>
                                <option value="Japan">Japan</option>
                                <option value="Nepal">Nepal</option>
                                <option value="Singapore">Singapore</option>
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="United States">United States</option>
                            </select>
                        </div>
                    </li>
                    <li>
                        <textarea class="form-control" id="txt_box" maxlength="250" rows="4" placeholder="Enter Your Query" name="txt_box" required="required"></textarea>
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
                        <a href="mailto:info@tibettrekkingtour.com">info@tibettrekkingtour.com</a><br />
                    </div>
                </li>

                <li>
                    <div class="imgicon"><img src="https://www.shikhar.com/images/icons/mobile.png" alt="Call Us" /></div>
                    <div class="shi-contactdetail">
                        <span>Call Us</span>
                        +977 1 555 0198
                    </div>
                </li>

                <li>
                    <div class="imgicon"><img src="https://www.shikhar.com/images/icons/maps.png" alt="Address" /></div>
                    <div class="shi-contactdetail">
                        <span>Address</span>
                        Barkhor East Road, Lhasa &bull; Thamel Marg, Kathmandu
                    </div>
                </li>
            </ul>

            <div class="setblk">
                <div class="rhead">Customer Review</div>
                <ul class="stbnlik">
                    <li><a href="#">Trustpilot</a></li>
                    <li>|</li>
                    <li><a href="#">Tripadvisor</a></li>
                    <li>|</li>
                    <li><a href="#">Google Reviews</a></li>
                </ul>
            </div>
        </div>

        <ul class="shi-btmsocal">
            <li><a href="#"><i class="fa fa-facebook fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="#"><i class="fa fa-instagram fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="#"><i class="fa fa-twitter fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="#"><i class="fa fa-youtube fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="#"><i class="fa fa-whatsapp fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="mailto:info@tibettrekkingtour.com"><i class="fa fa-envelope fa-lg" aria-hidden="true"></i></a></li>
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
    </script>
@endpush
