@extends('frontend.layouts.app')

@section('hero')
    <div class="newslide">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide" style="background-image:url(https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=1800&q=80);">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Journey Across the Roof of the World</div>
                        <div class="subhead1">Handcrafted Tibet Cultural Tours &amp; Himalayan Expeditions</div>
                        <div class="ptxt">Lhasa &bull; Shigatse &bull; Everest North Base Camp &bull; Full Tibet Permit Support</div>
                        <div class="sbtns"><a href="#">Plan Your Tibet Trip</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url(https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1800&q=80);">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Mount Kailash &amp; Lake Manasarovar Yatra</div>
                        <div class="subhead1">Walk the Sacred 52-km Himalayan Kora</div>
                        <div class="ptxt">Guided Pilgrimages with Medical Oxygen, Experienced Sherpa Support &amp; Private 4x4 Fleet</div>
                        <div class="sbtns"><a href="#">Explore Kailash Routes</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url(https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1800&q=80);">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Everest North Face &amp; Rongbuk Valley</div>
                        <div class="subhead1">Cross Turquoise Alpine Lakes &amp; 5,000m Passes</div>
                        <div class="ptxt">Overland Departures from Lhasa and Kathmandu Along the Scenic Friendship Highway</div>
                        <div class="sbtns"><a href="#">View Overland Tours</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url(https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&w=1800&q=80);">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Timeless Monasteries &amp; Living Traditions</div>
                        <div class="subhead1">Discover Potala Palace, Jokhang &amp; Sera Monastic Debates</div>
                        <div class="ptxt">Native Tibetan Guides &amp; Acclimatization-First Itineraries Tailored to Your Pace</div>
                        <div class="sbtns"><a href="#">Discover Cultural Tours</a></div>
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
    {{-- 1. Find a Tour Search Bar --}}
    <div class="shi-searchbg sec-slide-effect">
        <div class="container">
            <div class="tt-search-card">
                <form name="formnewsearch" method="post" action="#" onsubmit="return false;">
                    <div class="row align-items-center">
                        <div class="col-12 col-lg-2 mb-3 mb-lg-0">
                            <div class="small text-uppercase font-weight-bold" style="color: #fbbf24; letter-spacing: 0.08em;">Plan Your Route</div>
                            <div class="font-weight-bold text-white" style="font-size: 20px; line-height: 1.2;">Find a Tour</div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3 mb-2 mb-lg-0">
                            <select class="form-control" name="theme_id" id="theme_id">
                                <option value="0">Select Travel Style</option>
                                <option value="1">Cultural &amp; Monastery Tours</option>
                                <option value="2">Mount Kailash Pilgrimage</option>
                                <option value="3">Everest North Base Camp</option>
                                <option value="4">Overland 4x4 Expeditions</option>
                                <option value="5">High-Altitude Trekking</option>
                                <option value="6">Saga Dawa Festival Tours</option>
                                <option value="7">Photography Expeditions</option>
                                <option value="8">Qinghai-Tibet Sky Train</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-2 mb-2 mb-lg-0">
                            <select class="form-control" name="page_id" id="page_id">
                                <option value="0">Select Region</option>
                                <option value="1">Lhasa Valley</option>
                                <option value="2">Mount Kailash &amp; Ngari</option>
                                <option value="3">Everest North Camp</option>
                                <option value="4">Shigatse &amp; Gyantse</option>
                                <option value="5">Namtso Heavenly Lake</option>
                                <option value="6">Nyingchi &amp; Eastern Tibet</option>
                                <option value="7">Kathmandu to Lhasa</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-2 mb-2 mb-lg-0">
                            <select class="form-control" id="days" name="days">
                                <option value="0">Select Duration</option>
                                <option value="1">4 &ndash; 6 Days</option>
                                <option value="2">7 &ndash; 10 Days</option>
                                <option value="3">11 &ndash; 15 Days</option>
                                <option value="4">16+ Days</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="d-flex" style="gap: 8px;">
                                <select class="form-control" name="destination_of_month_id" id="destination_of_month_id">
                                    <option value="0">Departure</option>
                                    <option value="4">April</option>
                                    <option value="5">May</option>
                                    <option value="6">June</option>
                                    <option value="7">July</option>
                                    <option value="8">August</option>
                                    <option value="9">September</option>
                                    <option value="10">October</option>
                                </select>
                                <button type="submit" class="tt-enquiry-submit px-4" style="height: 44px; padding: 0 20px; white-space: nowrap;">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- 2. Featured Tibet & Himalayan Journeys --}}
    <div class="shi-onpack sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt"><span style="font-size: 80%;">Featured Tibet &amp; Himalayan Tours</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Handpicked plateau circuits with private 4x4 transport, local Tibetan guides, and all permits included.</span></div>

            <ul class="tourlist">
                <li>
                    <div class="tourinner">
                        <a href="#">
                            <img src="https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&w=800&q=80" alt="Lhasa Heritage & Yamdrok Explorer" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">6 Days / 5 Nights</div>
                            <div class="shi-theadinner"><a href="#">Lhasa Heritage &amp; Yamdrok Explorer</a></div>
                            <p class="shi-textinner">Potala Palace &rarr; Jokhang Temple &rarr; Sera Monastery &rarr; Yamdrok Turquoise Lake &rarr; Karola Glacier</p>
                            <a href="#" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="#">
                            <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=800&q=80" alt="Trans-Himalayan Kathmandu to Lhasa" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">9 Days / 8 Nights</div>
                            <div class="shi-theadinner"><a href="#">Trans-Himalayan Kathmandu to Lhasa</a></div>
                            <p class="shi-textinner">Kathmandu &rarr; Gyirong Valley &rarr; Tingri &rarr; Everest Base Camp &rarr; Shigatse &rarr; Lhasa</p>
                            <a href="#" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="#">
                            <img src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=800&q=80" alt="Namtso Lake & Ganden Trail" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">7 Days / 6 Nights</div>
                            <div class="shi-theadinner"><a href="#">Namtso Heavenly Lake &amp; Ganden Trail</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Ganden Monastery Kora &rarr; Yangpachen Hot Springs &rarr; Namtso Lake Shore</p>
                            <a href="#" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    {{-- 3. Travel That Matches Your Mood --}}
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
                                    <a href="#" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Sacred Kailash Kora</div>
                                        </div>
                                        <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=600&q=80" alt="Sacred Kailash Kora" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="#" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Monastery &amp; Heritage</div>
                                        </div>
                                        <img src="https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&w=600&q=80" alt="Monastery & Heritage" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="#" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Overland 4x4 Routes</div>
                                        </div>
                                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=600&q=80" alt="Overland 4x4 Routes" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="#" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">High-Altitude Treks</div>
                                        </div>
                                        <img src="https://images.unsplash.com/photo-1454496522488-7a8e488e8606?auto=format&fit=crop&w=600&q=80" alt="High-Altitude Treks" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="#" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Photography Expeditions</div>
                                        </div>
                                        <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=600&q=80" alt="Photography Expeditions" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="#" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Alpine Lakes &amp; Passes</div>
                                        </div>
                                        <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=600&q=80" alt="Alpine Lakes & Passes" />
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

    {{-- 4. Discover Tibet's Sacred Regions (Moved Up) --}}
    <div class="shi-destinationpkg sec-slide-effect">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt"><span style="font-size: 80%;">Discover Tibet&rsquo;s Sacred Regions</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Thoughtfully paced routes blending spiritual depth, alpine scenery, and warm Tibetan hospitality</span></div>

            <ul class="shi-destinationlist">
                <li>
                    <div class="shi-destiblk">
                        <div class="shi-destiheading">
                            <a href="#">Lhasa &amp; Potala</a>
                        </div>
                        <div class="imgblk">
                            <a href="#">
                                <img src="https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&w=700&q=80" alt="Lhasa & Potala" />
                            </a>
                        </div>
                        <p>Explore the iconic Potala Palace, Jokhang Temple, and vibrant Barkhor pilgrim circuit in the cultural heart of Tibet...</p>
                        <div class="shi-stip">
                            <div class="blk"><a href="#">View All Packages</a></div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="shi-destiblk">
                        <div class="shi-destiheading">
                            <a href="#">Mount Kailash</a>
                        </div>
                        <div class="imgblk">
                            <a href="#">
                                <img src="https://images.unsplash.com/photo-1486870591958-9b9d0d1dda99?auto=format&fit=crop&w=700&q=80" alt="Mount Kailash" />
                            </a>
                        </div>
                        <p>Embark on the sacred 52-km parikrama around Mount Kailash and reflect beside the tranquil shores of Lake Manasarovar...</p>
                        <div class="shi-stip">
                            <div class="blk"><a href="#">View All Packages</a></div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="shi-destiblk">
                        <div class="shi-destiheading">
                            <a href="#">Everest North Camp</a>
                        </div>
                        <div class="imgblk">
                            <a href="#">
                                <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=700&q=80" alt="Everest North Camp" />
                            </a>
                        </div>
                        <p>Drive across sweeping Himalayan passes to Rongbuk Monastery and witness sunrise over the towering north face of Everest...</p>
                        <div class="shi-stip">
                            <div class="blk"><a href="#">View All Packages</a></div>
                        </div>
                    </div>
                </li>
            </ul>

            <div class="viewallblk">
                <a href="#" class="shi-btn btncol">View All Destinations</a>
            </div>
        </div>
    </div>

    {{-- 5. High-Altitude Kailash & Trekking Expeditions --}}
    <div class="shi-toppack sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt"><span style="font-size: 80%;">Kailash Yatra &amp; High-Altitude Treks</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Guided expeditions across remote valleys and sacred mountain passes led by veteran Tibetan crews</span></div>

            <ul class="tourlist">
                <li>
                    <div class="tourinner">
                        <a href="#">
                            <img src="https://images.unsplash.com/photo-1486870591958-9b9d0d1dda99?auto=format&fit=crop&w=800&q=80" alt="Mount Kailash Kora" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">15 Days / 14 Nights</div>
                            <div class="shi-theadinner"><a href="#">Mount Kailash &amp; Manasarovar Kora</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Shigatse &rarr; Saga &rarr; Lake Manasarovar &rarr; Darchen &rarr; 3-Day Kailash Parikrama</p>
                            <a href="#" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li class="applytri">
                    <div class="tourinner">
                        <a href="#">
                            <img src="https://images.unsplash.com/photo-1454496522488-7a8e488e8606?auto=format&fit=crop&w=800&q=80" alt="Ganden to Samye Trek" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">10 Days / 9 Nights</div>
                            <div class="shi-theadinner"><a href="#">Ganden to Samye Monastery Trek</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Ganden Monastery &rarr; Chitu La Pass (5,100m) &rarr; Samye &rarr; Tsedang</p>
                            <a href="#" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="#">
                            <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=800&q=80" alt="Everest Kangshung Face" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">18 Days / 17 Nights</div>
                            <div class="shi-theadinner"><a href="#">Everest Kangshung East Face Trek</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Kharta Valley &rarr; Shao La &rarr; Pethang Ringmo &rarr; Kangshung Base</p>
                            <a href="#" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
            </ul>

            <div class="viewallblk">
                <a href="#" class="shi-btn btncol">Explore Expeditions</a>
            </div>
        </div>
    </div>

    {{-- 6. Why Travelers Choose Tibet Trekking Tour --}}
    <div class="shi-tourpackages">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                    <div class="tt-why-photo-wrap">
                        <img src="https://images.unsplash.com/photo-1526772662000-3f88f10405ff?auto=format&fit=crop&w=1000&q=80" alt="Tibet Trekking Tour Expedition" />
                        <div class="tt-why-badge">
                            <div class="font-weight-bold" style="color: #fbbf24; font-size: 14px;">100% Official Tibet Permits</div>
                            <div class="small text-white-50">Direct Lhasa &amp; Kathmandu Ground Operations</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 pl-lg-5">
                    <div class="shi-tourheadtxt mb-2" style="color: #fbbf24; font-size: 30px; line-height: 1.25;">Why Travelers Choose Tibet Trekking Tour</div>
                    <div class="shi-subtourheadtxt mb-4" style="color: #cbd5e1; font-size: 15px;">Acclimatization-first itineraries, native Tibetan scholars, and reliable high-altitude logistics across the plateau.</div>

                    <div class="tt-why-item">
                        <div class="tt-why-icon"><i class="fa fa-id-card-o"></i></div>
                        <div>
                            <strong class="text-white d-block">Direct Permit &amp; Visa Handling</strong>
                            <span class="small" style="color: #cbd5e1;">Tibet Entry Permits, Alien&rsquo;s Permits, and border clearances processed in-house without delays.</span>
                        </div>
                    </div>

                    <div class="tt-why-item">
                        <div class="tt-why-icon"><i class="fa fa-heartbeat"></i></div>
                        <div>
                            <strong class="text-white d-block">Altitude-Smart Safety Protocol</strong>
                            <span class="small" style="color: #cbd5e1;">Medical oxygen cylinders, pulse oximeters, and gradual elevation pacing on every trek.</span>
                        </div>
                    </div>

                    <div class="tt-why-item">
                        <div class="tt-why-icon"><i class="fa fa-users"></i></div>
                        <div>
                            <strong class="text-white d-block">Native Tibetan Guides &amp; Crews</strong>
                            <span class="small" style="color: #cbd5e1;">Fluent English-speaking local historians and mountain-certified 4x4 drivers.</span>
                        </div>
                    </div>

                    <div class="tt-why-item">
                        <div class="tt-why-icon"><i class="fa fa-car"></i></div>
                        <div>
                            <strong class="text-white d-block">Modern Overland 4WD Fleet</strong>
                            <span class="small" style="color: #cbd5e1;">Licensed Land Cruisers and tourist coaches maintained for high Himalayan passes.</span>
                        </div>
                    </div>

                    <div class="tt-why-item">
                        <div class="tt-why-icon"><i class="fa fa-shield"></i></div>
                        <div>
                            <strong class="text-white d-block">Transparent, All-Inclusive Pricing</strong>
                            <span class="small" style="color: #cbd5e1;">Clear inclusions with boutique Lhasa stays and zero hidden surcharges.</span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="#" class="tt-enquiry-submit d-inline-block text-decoration-none">Explore Tibet Packages</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 7. Signature Cultural & Overland Tours --}}
    <div class="shi-toppackother sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt"><span style="font-size: 80%;">Signature Cultural &amp; Overland Tours</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Immersive routes through ancient Tibetan valleys, sky-train corridors, and alpine forests</span></div>

            <ul class="tourlist">
                <li>
                    <div class="tourinner">
                        <a href="#">
                            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=800&q=80" alt="Nyingchi & Basum Tso" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">7 Days / 6 Nights</div>
                            <div class="shi-theadinner"><a href="#">Nyingchi Forests &amp; Basum Tso Lake</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Basum Tso &rarr; Lulang Forest &rarr; Yarlung Tsangpo Grand Canyon</p>
                            <a href="#" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li class="applytri">
                    <div class="tourinner">
                        <a href="#">
                            <img src="https://images.unsplash.com/photo-1526772662000-3f88f10405ff?auto=format&fit=crop&w=800&q=80" alt="Tsedang & Yarlung Valley" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">6 Days / 5 Nights</div>
                            <div class="shi-theadinner"><a href="#">Yarlung Valley &amp; Samye Heritage</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Yumbulagang Palace &rarr; Samye Monastery &rarr; Yamdrok Lake</p>
                            <a href="#" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="#">
                            <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=800&q=80" alt="Saga Dawa Festival" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">14 Days / 13 Nights</div>
                            <div class="shi-theadinner"><a href="#">Saga Dawa Festival &amp; Kailash Tour</a></div>
                            <p class="shi-textinner">Lhasa &rarr; Gyantse &rarr; Tarboche Flagpole Ceremony &rarr; Kailash Kora</p>
                            <a href="#" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
            </ul>

            <div class="viewallblk">
                <a href="#" class="shi-btn btncol">Explore Packages</a>
            </div>
        </div>
    </div>

    {{-- 8. Core Travel & Permit Services --}}
    <div class="shi-bestservices sec-slide-effect">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt colyellow">Our Core Travel &amp; Permit Services</div>
            <div class="shi-subheadtxt colwhite">Seamless Ground Operations Across Tibet &amp; Nepal</div>
            <div class="row">
                <div class="col-sm-12 col-md-6 col-lg-6">
                    <ul class="shi-servicelist">
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-file-text-o fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Official Tibet Travel Permits</div>
                                <p>End-to-end processing of Tibet Entry Permits, Alien&rsquo;s Travel Permits, and Military Permits for restricted Ngari and Everest zones.</p>
                            </div>
                        </li>
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-car fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Private 4x4 Overland Fleet</div>
                                <p>Comfortable, high-altitude-ready Land Cruisers and tourist vans with licensed Tibetan drivers for smooth mountain crossings.</p>
                            </div>
                        </li>
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-users fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Custom Group &amp; B2B Departures</div>
                                <p>Tailored private tours and white-label ground handling for international travel agencies, spiritual groups, and clubs.</p>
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
                                <div class="htxt">High-Altitude Camp Support</div>
                                <p>Four-season tents, yak porters, hot meals, and supplemental oxygen for Kailash Kora and remote Himalayan treks.</p>
                            </div>
                        </li>
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-bed fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Handpicked Tibetan Stays</div>
                                <p>Oxygen-equipped boutique heritage hotels in Lhasa and clean, vetted guesthouses along the Everest and Kailash routes.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- 9. Traveler Stories --}}
    <div class="shi-customersreview sec-slide-effect">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt colyellow">Traveler Stories From the Plateau</div>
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

    {{-- 10. Quick Enquiry --}}
    <div class="shi-addressform sec-slide-effect">
        <div class="container">
            <div class="tt-enquiry-wrap">
                <div class="text-center mb-4">
                    <span class="badge badge-warning px-3 py-1 mb-2" style="background: #fef08a; color: #1e293b; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;">Plan Your Expedition</span>
                    <h2 class="font-weight-bold mb-1" style="color: #1e293b; font-size: 28px;">Quick Enquiry</h2>
                    <p class="text-muted mb-0" style="font-size: 14.5px;">Tell us your preferred Tibet route and travel dates. Our specialists reply within 12 hours.</p>
                </div>

                <form method="post" action="#" name="quickform" autocomplete="off" role="form" id="quickform" onsubmit="return false;">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="small font-weight-bold text-dark mb-1">Full Name *</label>
                            <input type="text" name="fullname" id="fullname" placeholder="Enter Your Name" class="form-control" required="required" />
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="small font-weight-bold text-dark mb-1">Email Address *</label>
                            <input type="email" id="txtEmail" name="txtEmail" placeholder="Enter Your Email" class="form-control" autocomplete="off" required="required" />
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="small font-weight-bold text-dark mb-1">Phone / WhatsApp *</label>
                            <input minlength="7" maxlength="15" id="txtMobile" type="text" name="txtMobile" class="form-control" placeholder="Enter Your Phone / WhatsApp" onkeypress="return isNumber(event)" autocomplete="off" required="required" />
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="small font-weight-bold text-dark mb-1">Country *</label>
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
                        <div class="col-12 mb-4">
                            <label class="small font-weight-bold text-dark mb-1">Trip Details &amp; Questions *</label>
                            <textarea class="form-control" id="txt_box" maxlength="250" rows="3" placeholder="Share your preferred Tibet dates, group size, or route (e.g., Lhasa, Kailash, Everest)..." name="txt_box" required="required"></textarea>
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" id="submit-btn" name="submit" class="tt-enquiry-submit">
                                <i class="fa fa-paper-plane mr-2"></i> Send Enquiry
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- 11. Contact & Social Strip --}}
    <div class="shi-addresscolor">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12 col-md-4 mb-3 mb-md-0">
                    <div class="tt-contact-card">
                        <div class="tt-contact-icon"><i class="fa fa-envelope"></i></div>
                        <h6>Email Us</h6>
                        <a href="mailto:info@tibettrekkingtour.com">info@tibettrekkingtour.com</a>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-3 mb-md-0">
                    <div class="tt-contact-card">
                        <div class="tt-contact-icon"><i class="fa fa-phone"></i></div>
                        <h6>Call / WhatsApp</h6>
                        <p>+977 1 555 0198</p>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="tt-contact-card">
                        <div class="tt-contact-icon"><i class="fa fa-map-marker"></i></div>
                        <h6>Operations Hubs</h6>
                        <p>Barkhor East Road, Lhasa &bull; Thamel Marg, Kathmandu</p>
                    </div>
                </div>
            </div>

            <div class="setblk">
                <div class="rhead">Guest Reviews</div>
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

    {{-- 12. Accreditations & Travel Standards --}}
    <div class="shi-white-bg">
        <div class="container">
            <div class="shi-main-hdg">Licensed Tibet &amp; Himalayan Operations</div>
            <p class="shi-txtpar">Authorized for Tibet Travel Permit processing, Mount Kailash overland expeditions, and high-altitude trekking logistics across the Tibetan plateau.</p>
            <div class="clr"></div>
        </div>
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
