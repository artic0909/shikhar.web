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
                            <div class="small text-uppercase font-weight-bold" style="color: #b45309; letter-spacing: 0.08em;">Plan Your Route</div>
                            <div class="font-weight-bold" style="color: #1e293b; font-size: 20px; line-height: 1.2;">Find a Tour</div>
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

    {{-- 1B. Our Story (from Our-Story.docx) --}}
    <div id="our-story" class="tt-simple-section bg-white-sec sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt" style="color: #1e293b;"><span style="font-size: 80%;">Our Story</span></div>
            <div class="shi-subheadtxt mb-4" style="color: #475569;"><span style="font-size: 70%;">A local Lhasa-based Tibet travel company &mdash; direct service and authentic journeys</span></div>

            <p class="text-center mx-auto mb-4" style="max-width: 820px; color: #475569; font-size: 15px; line-height: 1.7;">
                We are a locally owned and operated Tibet travel company rooted in Lhasa, founded and managed by native Tibetan guides with years of professional experience serving international travellers. Unlike large overseas resellers and online platforms that outsource trips to unknown local suppliers, we are the direct service provider for every journey we arrange.
            </p>

            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-certificate"></i></div>
                            <h5>Certified Native Tibetan Team</h5>
                        </div>
                        <p class="mb-0">Our team holds official tour guiding certificates and has travelled across every corner of Tibet: Lhasa, Lhoka, Shigatse, Nyingchi and the remote highlands of Ngari. We have built close, respectful connections with local monasteries, village communities, hotel owners and trusted drivers.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-compass"></i></div>
                            <h5>Authentic Cultural &amp; Spiritual Routes</h5>
                        </div>
                        <p class="mb-0">We craft immersive experiences: quiet visits to ancient monasteries such as Samye, Mindrolling and Shadrubling, sunrise views over Yamdrok Lake, slow drives along the legendary G318 highway, photography tours of alpine lakes and glaciers, cycling adventures and Mount Kailash pilgrimage circuits.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3 mb-md-0">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-sliders"></i></div>
                            <h5>Tailored to Your Pace &amp; Style</h5>
                        </div>
                        <p class="mb-0">Every itinerary we design is built around care for our guests, respect for local traditions and protection of the fragile highland environment. Whether you are a solo cultural traveller, a couple, a photography enthusiast or a small pilgrimage group, we tailor each trip to your pace and interests.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-handshake-o"></i></div>
                            <h5>End-to-End Local Care</h5>
                        </div>
                        <p class="mb-0">From your first enquiry until we see you safely depart from Lhasa airport or railway station, our local team stays with you &mdash; handling all paperwork, permits, transport, accommodation, monastery arrangements and on-trip support far from commercial tourist traps.</p>
                    </div>
                </div>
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

    {{-- 2B. Why Travel With Us (from Why-Travel-With-Us.docx) --}}
    <div id="why-travel-with-us" class="tt-simple-section bg-light-sec sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt" style="color: #1e293b;"><span style="font-size: 80%;">Why Travel With Us</span></div>
            <div class="shi-subheadtxt mb-4" style="color: #475569;"><span style="font-size: 70%;">Licensed local guides, transparent pricing and full support throughout your trip</span></div>

            <div class="row">
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-building-o"></i></div>
                            <h5>Direct Local Operator, No Middleman</h5>
                        </div>
                        <p class="mb-0">Based in Lhasa with no third-party subcontractors and no hidden markup. Every driver, guide and service is arranged directly by our team with transparent pricing and zero compulsory shopping stops.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-id-badge"></i></div>
                            <h5>Licensed Native Tibetan Guides</h5>
                        </div>
                        <p class="mb-0">Fluent English-speaking guides with official licences. Beyond Potala Palace and Jokhang Temple, we share Tibetan royal history, Buddhist philosophy, and lesser-known sites like Mindrolling, Shadrubling, and Lhoka hermitages.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-map-signs"></i></div>
                            <h5>Flexible, Customised Itineraries</h5>
                        </div>
                        <p class="mb-0">Lhasa tours, Lhoka pilgrimages, Yamdrok Lake, Everest Base Camp, Nyingchi forests, G318 overland, Mount Kailash circuits, photography, cycling, honeymoon soft adventures, and festivals adapted to your pace.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3 mb-lg-0">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-file-text-o"></i></div>
                            <h5>Professional Permit Support</h5>
                        </div>
                        <p class="mb-0">Full handling of the Tibet Travel Permit and additional border permits required for Everest Base Camp and Ngari. We guide you clearly on every document and follow up closely until approval.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 mb-3 mb-md-0">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-heartbeat"></i></div>
                            <h5>Safety &amp; Altitude Care</h5>
                        </div>
                        <p class="mb-0">Gradual altitude gain itineraries, well-stocked first-aid kits in every vehicle, daily guest monitoring, and experienced mountain drivers operating strictly maintained vehicles.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-life-ring"></i></div>
                            <h5>24-Hour Support &amp; Responsible Travel</h5>
                        </div>
                        <p class="mb-0">Reach our Lhasa team day or night for route adjustments, hotel changes, or medical help. Your travel spending directly supports local Tibetan families while protecting the plateau environment.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2C. Tibet Travel Permit Guide (from Tibet-Permit-Guide.docx) --}}
    <div id="tibet-permit-guide" class="tt-simple-section bg-yellow-sec sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt" style="color: #1e293b;"><span style="font-size: 80%;">Tibet Travel Permit Guide</span></div>
            <div class="shi-subheadtxt mb-4" style="color: #334155;"><span style="font-size: 70%;">Everything international travellers need to know before entering Tibet</span></div>

            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-globe"></i></div>
                            <h5>Who Needs a Tibet Travel Permit?</h5>
                        </div>
                        <p class="mb-0">All travellers holding non-Chinese passports must apply before arrival &mdash; whether flying into Lhasa, taking the train, or entering overland. Independent travel is not permitted; you must arrange your permit and tour through a registered local Tibet travel agency. You will show the original permit with your passport at check-in and roadside checkpoints.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-folder-open-o"></i></div>
                            <h5>Documents We Need From You</h5>
                        </div>
                        <ul class="pl-3 mb-0">
                            <li>Clear, full-page colour photo or scan of your passport information page (valid 6+ months after departure).</li>
                            <li>Your occupation information.</li>
                            <li>Your confirmed travel dates and full planned itinerary matching the places you will visit.</li>
                            <li>Extra supporting paperwork if required for certain nationalities or visa types.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3 mb-md-0">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-clock-o"></i></div>
                            <h5>Timeline (15&ndash;20 Days) &amp; Border Permits</h5>
                        </div>
                        <p class="mb-2">Send all documents <strong>15 to 20 working days</strong> before arrival in Lhasa. Once approved, we hand the original permit to you on arrival or send it to your arrival point.</p>
                        <p class="mb-0">The basic permit covers Lhasa, central Lhoka, and Shigatse city. For Everest Base Camp, Mount Kailash, Lake Manasarovar, and most of Ngari, we also process your <strong>Alien&rsquo;s Travel Permit</strong> together in one step.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-check-square-o"></i></div>
                            <h5>Important Rules to Remember</h5>
                        </div>
                        <ul class="pl-3 mb-0">
                            <li>Carry the <strong>original paper permit</strong> at all times (digital copies are not accepted at checkpoints).</li>
                            <li>Visit only the locations listed on your approved itinerary; route changes may require re-applying.</li>
                            <li>Valid strictly for the travel dates stated on the document; cannot be sold, lent, or altered.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2D. Altitude & Safety Guide (from Altitude-and-Safety.docx) --}}
    <div id="altitude-safety" class="tt-simple-section bg-white-sec sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt" style="color: #1e293b;"><span style="font-size: 80%;">Altitude &amp; Safety Guide</span></div>
            <div class="shi-subheadtxt mb-4" style="color: #475569;"><span style="font-size: 70%;">How to prepare for high elevation and travel safely on the Tibetan plateau</span></div>

            <div class="row mb-3">
                <div class="col-6 col-md-4 col-lg-2 mb-2"><div class="tt-elevation-pill"><strong>Tsedang</strong><br>~3,500m</div></div>
                <div class="col-6 col-md-4 col-lg-2 mb-2"><div class="tt-elevation-pill"><strong>Lhasa</strong><br>~3,650m</div></div>
                <div class="col-6 col-md-4 col-lg-2 mb-2"><div class="tt-elevation-pill"><strong>Shigatse</strong><br>~3,800m</div></div>
                <div class="col-6 col-md-4 col-lg-2 mb-2"><div class="tt-elevation-pill"><strong>Yamdrok Lake</strong><br>4,400&ndash;4,700m</div></div>
                <div class="col-6 col-md-4 col-lg-2 mb-2"><div class="tt-elevation-pill"><strong>Everest Base Camp</strong><br>~5,200m</div></div>
                <div class="col-6 col-md-4 col-lg-2 mb-2"><div class="tt-elevation-pill"><strong>Ngari &amp; Kailash</strong><br>4,500m+ (passes &gt;5,000m)</div></div>
            </div>

            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-tint"></i></div>
                            <h5>Recommended Acclimatisation Rules</h5>
                        </div>
                        <ul class="pl-3 mb-0">
                            <li>Take it extremely slow on days 1&ndash;2 in Lhasa (no running, rushing stairs, or heavy exercise).</li>
                            <li>Drink plenty of clean water daily, eat light regular meals, and avoid alcohol for the first 2&ndash;3 days.</li>
                            <li>Do not smoke at high altitude; carry warm layers, lip balm, and sunscreen for strong plateau UV.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-medkit"></i></div>
                            <h5>What We Do to Keep You Safe</h5>
                        </div>
                        <p class="mb-0">We design every itinerary with gradual altitude gain. Our guides monitor guests daily, and every tour vehicle carries a <strong>first-aid kit, pulse oximeter, and emergency oxygen</strong>, along with hospital contacts across all travel zones. Experienced plateau drivers slow down in rain, snow, fog, or ice and avoid risky night driving.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3 mb-md-0">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-ambulance"></i></div>
                            <h5>When You Need Urgent Medical Help</h5>
                        </div>
                        <p class="mb-0">Tell your guide immediately if you experience a severe unrelenting headache, repeated vomiting, difficulty breathing while resting, chest tightness, confusion, or a persistent cough. Our team will arrange immediate transport to lower elevation and medical support.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="tt-simple-card">
                        <div class="tt-simple-card-head">
                            <div class="tt-simple-icon"><i class="fa fa-user-md"></i></div>
                            <h5>Who Should Take Extra Care</h5>
                        </div>
                        <p class="mb-0">Travellers with serious heart disease, chronic lung disease, uncontrolled high blood pressure, severe anaemia, recent major surgery, or pregnant guests should consult a doctor for a medical check before booking a high-altitude Tibet tour.</p>
                    </div>
                </div>
            </div>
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
                            <div class="font-weight-bold" style="color: #b45309; font-size: 14px;">100% Official Tibet Permits</div>
                            <div class="small" style="color: #475569;">Direct Lhasa &amp; Kathmandu Ground Operations</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 pl-lg-5">
                    <div class="shi-tourheadtxt mb-2" style="color: #1e293b; font-size: 30px; line-height: 1.25;">Why Travelers Choose Tibet Trekking Tour</div>
                    <div class="shi-subtourheadtxt mb-4" style="color: #475569; font-size: 15px;">Acclimatization-first itineraries, native Tibetan scholars, and reliable high-altitude logistics across the plateau.</div>

                    <div class="tt-why-item">
                        <div class="tt-why-icon"><i class="fa fa-id-card-o"></i></div>
                        <div>
                            <strong class="d-block" style="color: #1e293b;">Direct Permit &amp; Visa Handling</strong>
                            <span class="small" style="color: #475569;">Tibet Entry Permits, Alien&rsquo;s Permits, and border clearances processed in-house without delays.</span>
                        </div>
                    </div>

                    <div class="tt-why-item">
                        <div class="tt-why-icon"><i class="fa fa-heartbeat"></i></div>
                        <div>
                            <strong class="d-block" style="color: #1e293b;">Altitude-Smart Safety Protocol</strong>
                            <span class="small" style="color: #475569;">Medical oxygen cylinders, pulse oximeters, and gradual elevation pacing on every trek.</span>
                        </div>
                    </div>

                    <div class="tt-why-item">
                        <div class="tt-why-icon"><i class="fa fa-users"></i></div>
                        <div>
                            <strong class="d-block" style="color: #1e293b;">Native Tibetan Guides &amp; Crews</strong>
                            <span class="small" style="color: #475569;">Fluent English-speaking local historians and mountain-certified 4x4 drivers.</span>
                        </div>
                    </div>

                    <div class="tt-why-item">
                        <div class="tt-why-icon"><i class="fa fa-car"></i></div>
                        <div>
                            <strong class="d-block" style="color: #1e293b;">Modern Overland 4WD Fleet</strong>
                            <span class="small" style="color: #475569;">Licensed Land Cruisers and tourist coaches maintained for high Himalayan passes.</span>
                        </div>
                    </div>

                    <div class="tt-why-item">
                        <div class="tt-why-icon"><i class="fa fa-shield"></i></div>
                        <div>
                            <strong class="d-block" style="color: #1e293b;">Transparent, All-Inclusive Pricing</strong>
                            <span class="small" style="color: #475569;">Clear inclusions with boutique Lhasa stays and zero hidden surcharges.</span>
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

    {{-- 8. Core Travel & Permit Services (Aligned with Provided Documents) --}}
    <div class="shi-bestservices sec-slide-effect">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt">Our Core Travel &amp; Permit Services</div>
            <div class="shi-subheadtxt mb-4">Direct Lhasa Operations, Official Permits &amp; High-Altitude Care</div>
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <div class="tt-service-card">
                        <div class="tt-service-icon"><i class="fa fa-building-o" aria-hidden="true"></i></div>
                        <div>
                            <h5>Direct Local Lhasa Operator</h5>
                            <p>Locally owned and operated in Lhasa with no third-party middlemen, clear communication, and transparent pricing with zero hidden fees.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <div class="tt-service-card">
                        <div class="tt-service-icon"><i class="fa fa-id-badge" aria-hidden="true"></i></div>
                        <div>
                            <h5>Licensed Native Tibetan Guides</h5>
                            <p>Fluent English-speaking local professionals with official guiding licences and deep knowledge of monasteries, rituals, and hidden valley trails.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <div class="tt-service-card">
                        <div class="tt-service-icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></div>
                        <div>
                            <h5>Tibet &amp; Border Permit Processing</h5>
                            <p>Complete handling of Tibet Travel Permits and Alien&rsquo;s Travel Permits for Everest Base Camp, Mount Kailash, and Ngari (15&ndash;20 working days).</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <div class="tt-service-card">
                        <div class="tt-service-icon"><i class="fa fa-medkit" aria-hidden="true"></i></div>
                        <div>
                            <h5>Altitude &amp; Oxygen Safety Protocol</h5>
                            <p>Gradual acclimatisation itineraries, daily guide monitoring, first-aid kits, pulse oximeters, and emergency oxygen carried in every vehicle.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3 mb-md-0">
                    <div class="tt-service-card">
                        <div class="tt-service-icon"><i class="fa fa-car" aria-hidden="true"></i></div>
                        <div>
                            <h5>Experienced Highland Drivers &amp; Fleet</h5>
                            <p>Careful mountain drivers operating strictly maintained vehicles across Lhasa, Shigatse, Nyingchi, G318, Everest, and Ngari routes.</p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="tt-service-card">
                        <div class="tt-service-icon"><i class="fa fa-phone" aria-hidden="true"></i></div>
                        <div>
                            <h5>24-Hour Local Emergency Support</h5>
                            <p>Round-the-clock assistance from our Lhasa team for route adjustments, hotel support, or urgent medical descent at any time.</p>
                        </div>
                    </div>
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
                    <span class="badge px-3 py-1 mb-2" style="background: #f9db54; color: #1e293b; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;">Plan Your Expedition</span>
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
            spaceBetween: 18,
            loop: true,
            autoplay: {
                delay: 3000,
                speed: 1000,
                disableOnInteraction: false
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
                576: {
                    slidesPerView: 2,
                    spaceBetween: 16
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 20
                },
                1024: {
                    slidesPerView: 4,
                    spaceBetween: 20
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

        var partnerSwiper = new Swiper('.tt-partner-swiper', {
            slidesPerView: 2,
            spaceBetween: 20,
            loop: true,
            speed: 900,
            autoplay: {
                delay: 1800,
                disableOnInteraction: false
            },
            breakpoints: {
                576: {
                    slidesPerView: 3,
                    spaceBetween: 24
                },
                768: {
                    slidesPerView: 4,
                    spaceBetween: 28
                },
                1024: {
                    slidesPerView: 6,
                    spaceBetween: 32
                }
            }
        });

        document.querySelectorAll('[data-guide-link]').forEach(function(link) {
            link.addEventListener('click', function(e) {
                var targetId = this.getAttribute('data-guide-link');
                var targetEl = document.getElementById(targetId);
                if (targetEl) {
                    e.preventDefault();
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    history.replaceState(null, '', '#' + targetId);
                }
            });
        });
    </script>
@endpush
