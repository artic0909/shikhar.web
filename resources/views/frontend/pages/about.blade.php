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
                <div class="tt-about-tabs" id="aboutTabs" role="tablist">
                    <button type="button" class="tt-about-tab-btn {{ $activeTab === 'our-story' ? 'active' : '' }}" data-tab-filter="our-story">
                        <i class="fa fa-book"></i> Our Story
                    </button>
                    <button type="button" class="tt-about-tab-btn {{ $activeTab === 'why-travel-with-us' ? 'active' : '' }}" data-tab-filter="why-travel-with-us">
                        <i class="fa fa-star"></i> Why Travel With Us
                    </button>
                    <button type="button" class="tt-about-tab-btn {{ $activeTab === 'tibet-permit-guide' ? 'active' : '' }}" data-tab-filter="tibet-permit-guide">
                        <i class="fa fa-id-card-o"></i> Tibet Permit Guide
                    </button>
                    <button type="button" class="tt-about-tab-btn {{ $activeTab === 'altitude-safety' ? 'active' : '' }}" data-tab-filter="altitude-safety">
                        <i class="fa fa-heartbeat"></i> Altitude &amp; Safety
                    </button>
                </div>

                <div class="tt-about-card">
                    <div id="our-story" class="tt-about-section {{ $activeTab === 'our-story' ? '' : 'd-none' }}" data-section-name="our-story">
                        <h1>Our Story</h1>
                        <p><strong>A local Lhasa-based Tibet travel company &mdash; direct service and authentic journeys</strong></p>
                        <p>We are a locally owned and operated Tibet travel company rooted in Lhasa, founded and managed by native Tibetan guides with years of professional experience serving international travellers. Unlike large overseas resellers and online platforms that outsource trips to unknown local suppliers, we are the direct service provider for every journey we arrange.</p>
                        <p>Our team holds official tour guiding certificates and has travelled across every corner of Tibet: Lhasa, Lhoka, Shigatse, Nyingchi and the remote highlands of Ngari. We have built close, respectful connections with local monasteries, village communities, hotel owners and trusted drivers. We have first-hand knowledge of sacred pilgrimage sites, hidden valley trails, seasonal weather changes, road conditions and the cultural etiquette that makes a visit to Tibet meaningful and respectful.</p>
                        <p>Our passion is sharing authentic Tibetan culture, history and spiritual heritage with guests from around the world. We do not only create standard sightseeing checklists. We craft immersive experiences: quiet visits to ancient monasteries such as Samye, Mindrolling and Shadrubling, sunrise views over Yamdrok Lake, slow drives along the legendary G318 highway, photography tours of alpine lakes and glaciers, cycling adventures and long Ngari pilgrimage circuits around Mount Kailash.</p>
                        <p>We understand that travelling to the Tibetan plateau is more than a holiday. It is a once-in-a-lifetime journey into a unique way of life. Every itinerary we design is built around care for our guests, respect for local traditions and protection of the fragile highland environment. Whether you are a solo cultural traveller, a couple looking for a peaceful retreat, a photography enthusiast or a small pilgrimage group, we tailor each trip to your pace, interests and travel style.</p>
                        <p>From the moment you send your first enquiry until we see you safely depart from Lhasa airport or railway station, our local team stays with you. We handle all complicated paperwork, permits, transport, accommodation, monastery arrangements and on-trip support. Our mission is to help you experience the real Tibet, far from crowded, commercial tourist traps.</p>
                    </div>

                    <div id="why-travel-with-us" class="tt-about-section {{ $activeTab === 'why-travel-with-us' ? '' : 'd-none' }}" data-section-name="why-travel-with-us">
                        <h1>Why Travel With Us</h1>
                        <p><strong>Licensed local guides, transparent pricing and full support throughout your trip</strong></p>
                        <p>Choosing the right local operator makes all the difference to your trip on the Tibetan plateau, and there are many reasons why international guests choose to travel with us.</p>

                        <p><strong>A direct local operator, not a middleman</strong><br>
                        We are a direct local operator based in Lhasa, with no third-party subcontractors and no hidden middleman markup. Many travel websites advertise Tibet tours but simply pass your booking to random local guides after collecting payment. When you book with us, you work directly with our Lhasa team from start to finish. Every driver, guide and service we provide is arranged and supervised by ourselves. This means clearer communication, reliable service, flexible adjustments while you travel, and fully transparent pricing with no surprise fees, compulsory shopping stops or hidden add-ons.</p>

                        <p><strong>Licensed Tibetan guides with deep local knowledge</strong><br>
                        Our guides are native Tibetan professionals with years of experience hosting overseas visitors. We speak fluent English and hold official guiding licences. We are not only trained to show you famous landmarks such as the Potala Palace and Jokhang Temple; we can share in-depth stories of Tibetan royal history, Buddhist philosophy, monastery rituals, local folk customs, traditional medicine and handicrafts. We know which temples welcome foreign visitors, the best quiet viewing spots, the right times to avoid crowds, and the proper manners for entering sacred sites. We can also take you to lesser-known spiritual destinations that most standard tour groups never reach, including Mindrolling Monastery, Shadrubling Monastery and remote hermitages across Lhoka.</p>

                        <p><strong>Flexible, customised itineraries</strong><br>
                        We offer a wide range of customisable trip themes to suit every traveller: classic Lhasa city tours, Lhoka cultural pilgrimage itineraries, Yamdrok Lake day trips, multi-day Shigatse and Everest Base Camp journeys, Nyingchi peach blossom and forest valley tours, the famous G318 overland route, Ngari Mount Kailash and Manasarovar circuits, highland photography expeditions, cycling trips, honeymoon soft adventures and seasonal festival tours. We adjust every schedule for your travel pace, fitness level and interests. If you want to slow down and spend extra time in a monastery, or stop for landscape photography along the way, we are happy to adapt the plan.</p>

                        <p><strong>Professional permit support</strong><br>
                        We provide full professional support for the Tibet Travel Permit and the additional border permits required for remote areas such as Everest Base Camp and Ngari. The permit process for foreign visitors can be confusing and strict, and many agencies make mistakes that delay or ruin trips. Our team completes permit applications regularly and understands the official requirements, document rules and timelines. We will clearly tell you what papers you need to submit and follow up closely until your permit is ready.</p>

                        <p><strong>Safety and altitude care</strong><br>
                        Safety and altitude preparation are always our top priority. We design all our itineraries with gradual altitude gain to help your body adapt gently to high elevation. Our guides carry well-stocked first-aid kits in every vehicle, monitor your condition carefully during the trip and give practical guidance before you arrive. We select experienced, careful local drivers with long experience on highland mountain roads, and we maintain our vehicles to strict safety standards.</p>

                        <p><strong>Local support and responsible travel</strong><br>
                        We provide 24-hour local emergency support throughout your entire stay in Tibet. If you have questions, feel unwell, need to change a hotel booking or adjust your route at any time, day or night, you can reach our Lhasa team. We also travel with deep respect for Tibetan communities. We encourage our guests to interact with local villagers respectfully, support small local family businesses and follow environmental rules to protect the plateau&rsquo;s sensitive natural landscape. When you travel with us, your travel spending supports local Tibetan families directly.</p>
                    </div>

                    <div id="tibet-permit-guide" class="tt-about-section {{ $activeTab === 'tibet-permit-guide' ? '' : 'd-none' }}" data-section-name="tibet-permit-guide">
                        <h1>Tibet Travel Permit Guide</h1>
                        <p><strong>Everything international travellers need to know before entering Tibet</strong></p>
                        <p>The Tibet Travel Permit is the essential official document required for all foreign passport holders to enter and travel within Tibet. It is important to understand the rules clearly before you plan your trip, as independent travel is not allowed for international visitors. You must arrange your permit and your tour through a registered local Tibet travel agency like us.</p>

                        <p><strong>Who needs a Tibet Travel Permit?</strong><br>
                        All travellers holding non-Chinese passports must apply for the Tibet Travel Permit before arrival. This applies whether you fly into Lhasa, take the train to Lhasa or enter via overland routes. You will be asked to show your original permit together with your valid passport when you check in for flights or trains heading to Lhasa, and at roadside checkpoints across the region during your sightseeing.</p>

                        <p><strong>Documents we need from you</strong></p>
                        <ul>
                            <li>A clear, full-page colour photo or scanned copy of your passport&rsquo;s main information page. Your passport must remain valid for at least six months after your planned departure date from Tibet.</li>
                            <li>Your occupation information.</li>
                            <li>Your confirmed travel dates and full planned itinerary. The route you submit for the permit must match the places you will actually visit while in Tibet.</li>
                            <li>Some special nationalities or visitors with certain visa types may need extra supporting paperwork; we will inform you if this applies to you after you send your passport copy.</li>
                        </ul>

                        <p><strong>Application timeline</strong><br>
                        We recommend sending all your documents to us <strong>15 to 20 working days</strong> before your arrival date in Lhasa. Official departments need time to review and approve each application. Applications submitted too close to your travel date risk being delayed or rejected. Once approved, we will arrange the original permit and hand it to you when you arrive in Lhasa, or send it to your arrival point as arranged.</p>

                        <p><strong>Extra permits for border and remote areas</strong><br>
                        The basic Tibet Travel Permit covers Lhasa, central Lhoka and Shigatse city. If you plan to travel to border zones, including Everest Base Camp, Mount Kailash, Lake Manasarovar and most parts of Ngari, you will need an additional Alien&rsquo;s Travel Permit (border permit). We can submit applications for this together with your main Tibet permit in one process, so you do not need to handle extra paperwork by yourself.</p>

                        <p><strong>Important rules to remember</strong></p>
                        <ul>
                            <li>You must carry the original paper permit with you at all times when travelling. Digital photos or copies are not accepted at official checkpoints.</li>
                            <li>You can only visit the locations listed on your approved permit itinerary. If you want to change your route after approval, you must tell us immediately; route changes may require re-applying for the permit.</li>
                            <li>The permit is only valid for the travel period stated on the document.</li>
                            <li>The permit belongs to the official administration; you cannot sell, lend or alter it in any way.</li>
                        </ul>
                        <p>We will walk you through every single step, answer all your permit questions and keep you updated as soon as we receive news about your approval.</p>
                    </div>

                    <div id="altitude-safety" class="tt-about-section {{ $activeTab === 'altitude-safety' ? '' : 'd-none' }}" data-section-name="altitude-safety">
                        <h1>Altitude &amp; Safety Guide</h1>
                        <p><strong>How to prepare for high elevation and travel safely on the Tibetan plateau</strong></p>
                        <p>Tibet sits on the world&rsquo;s highest plateau, and altitude is the most important factor to plan for before and during your journey. Good preparation helps you enjoy your trip comfortably and safely.</p>

                        <p><strong>Elevation reference for our main destinations</strong></p>
                        <ul>
                            <li>Lhasa &mdash; around 3,650 metres.</li>
                            <li>Tsedang (central Lhoka) &mdash; around 3,500 metres.</li>
                            <li>Shigatse city &mdash; around 3,800 metres.</li>
                            <li>Yamdrok Lake viewing points &mdash; roughly 4,400 to 4,700 metres.</li>
                            <li>Everest Base Camp &mdash; around 5,200 metres.</li>
                            <li>Ngari and Mount Kailash area &mdash; mostly above 4,500 metres, with passes over 5,000 metres.</li>
                        </ul>

                        <p><strong>How altitude sickness works</strong><br>
                        Altitude sickness happens because the air contains less oxygen at high elevation. It can affect anyone, even people who are normally very fit. Fitness does not make you immune. Symptoms may include mild headache, tiredness, loss of appetite, trouble sleeping, shortness of breath and slight dizziness. These mild symptoms are very common in the first one or two days after arriving in Lhasa.</p>

                        <p><strong>Our recommended acclimatisation rules</strong></p>
                        <ul>
                            <li>Take it extremely slow on your first and second day in Lhasa. Do not rush to climb stairs quickly, jog, run or do heavy exercise. Rest well and let your body adapt step by step. This is why most of our itineraries schedule quiet city sightseeing for the first two days, before heading out to higher lakes and mountain passes.</li>
                            <li>Drink plenty of clean water throughout each day. Hydration helps your body adjust to thin air.</li>
                            <li>Avoid drinking alcohol for the first two or three days after arrival. Alcohol worsens dehydration and altitude symptoms significantly.</li>
                            <li>Eat light, regular meals. Heavy, rich food can be harder for your body to digest at altitude.</li>
                            <li>Keep warm. The plateau weather changes fast: sunny warmth can turn cold and windy quickly. Coldness makes altitude discomfort worse. Bring warm layers, sun protection, lip balm and sunscreen, as UV radiation on the plateau is very strong.</li>
                            <li>Do not smoke at high altitude.</li>
                        </ul>

                        <p><strong>What we do to keep you safe</strong><br>
                        We design every itinerary with gradual altitude gain. We avoid jumping from Lhasa straight to 5,000-metre locations without proper acclimatisation time. Our local guides are trained to watch guests for signs of altitude issues every day. Every tour vehicle carries a first-aid kit, a pulse oximeter and emergency oxygen for temporary use. Our team also has contact information for local hospitals and medical clinics across all travel zones.</p>

                        <p><strong>When you need urgent medical help</strong><br>
                        You must tell your guide right away if you develop severe symptoms: a strong, unrelenting headache that medicine cannot ease, repeated vomiting, difficulty breathing even when resting, chest tightness, confusion or a persistent cough. These can be signs of serious altitude illness and need fast medical attention. Our team will arrange transport down to lower elevation and medical support immediately.</p>

                        <p><strong>Who should take extra care</strong><br>
                        Travellers with serious heart disease, chronic lung disease, uncontrolled high blood pressure, severe anaemia or recent major surgery should visit a doctor for a medical check and professional advice before booking a high-altitude Tibet tour. Pregnant guests also need medical consultation before travelling to the plateau.</p>

                        <p><strong>Other travel safety notes</strong><br>
                        Highland mountain roads can be winding, and weather conditions change rapidly. Our drivers are experienced plateau drivers who slow down in rain, snow, fog and icy conditions. We avoid risky night driving on remote mountain routes whenever possible. We also remind all guests to follow local safety notices, stay on marked paths near lakes and cliffs, and avoid approaching wild animals. With careful planning, slow acclimatisation and sensible habits, most visitors adapt well and have a wonderful, safe journey across the Tibetan plateau.</p>
                    </div>
                </div>
            </div>

            {{-- Section 1: About Tibet Trekking Tour (Stacked Full-Width) --}}
            <div class="tt-stacked-section tt-sec-nav-strip">
                <h2 class="tt-sec-title">About Tibet Trekking Tour</h2>
                <p class="tt-sec-sub">Jump directly to any of our Lhasa &amp; Himalayan travel guides.</p>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="{{ route('about.our-story') }}" data-tab-link="our-story" class="tt-quick-pill"><i class="fa fa-book"></i> Our Story</a>
                    <a href="{{ route('about.why-travel-with-us') }}" data-tab-link="why-travel-with-us" class="tt-quick-pill"><i class="fa fa-star"></i> Why Travel With Us</a>
                    <a href="{{ route('about.tibet-permit-guide') }}" data-tab-link="tibet-permit-guide" class="tt-quick-pill"><i class="fa fa-id-card-o"></i> Tibet Permit Guide</a>
                    <a href="{{ route('about.altitude-safety') }}" data-tab-link="altitude-safety" class="tt-quick-pill"><i class="fa fa-heartbeat"></i> Altitude &amp; Safety Guide</a>
                </div>
            </div>

            {{-- Section 2: Why Book With Us? (Stacked Full-Width) --}}
            <div class="tt-stacked-section tt-sec-why">
                <h2 class="tt-sec-title">Why Book With Us?</h2>
                <p class="tt-sec-sub">Direct local operations built around guest safety, permits, and authentic cultural access.</p>
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                        <div class="tt-why-mini-card"><i class="fa fa-map-pin"></i> Direct Local Lhasa Operator</div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                        <div class="tt-why-mini-card"><i class="fa fa-users"></i> Licensed Native Tibetan Guides</div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                        <div class="tt-why-mini-card"><i class="fa fa-tag"></i> Transparent Pricing, No Middlemen</div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                        <div class="tt-why-mini-card"><i class="fa fa-id-card-o"></i> In-House Tibet &amp; Border Permits</div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                        <div class="tt-why-mini-card"><i class="fa fa-line-chart"></i> Gradual Acclimatisation Routes</div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 mb-3">
                        <div class="tt-why-mini-card"><i class="fa fa-medkit"></i> Medical Oxygen &amp; Pulse Oximeters</div>
                    </div>
                </div>
            </div>

            {{-- Section 3: Ask Our Experts (Stacked Full-Width) --}}
            <div class="tt-stacked-section tt-sec-experts">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                    <div>
                        <h2 class="tt-sec-title text-white mb-1">Ask Our Experts</h2>
                        <p class="mb-0" style="color: #cbd5e1; font-size: 14px;">Speak directly with our Lhasa &amp; Kathmandu travel specialists for custom itineraries and permit advice.</p>
                    </div>
                    <a href="{{ route('contact') }}" class="btn btn-warning font-weight-bold mt-3 mt-md-0" style="background: #eab308; border-color: #eab308; color: #1e293b; border-radius: 8px; padding: 10px 22px;">
                        Send Custom Enquiry <i class="fa fa-paper-plane ml-1"></i>
                    </a>
                </div>
                <div class="row">
                    <div class="col-12 col-md-4 mb-3 mb-md-0">
                        <div class="tt-expert-item">
                            <i class="fa fa-phone-square"></i>
                            <div>
                                <div class="small" style="color: #94a3b8;">Direct Phone</div>
                                <a href="tel:+97715550198">+977 1 555 0198</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3 mb-md-0">
                        <div class="tt-expert-item">
                            <i class="fa fa-whatsapp"></i>
                            <div>
                                <div class="small" style="color: #94a3b8;">Instant Chat</div>
                                <a href="#">WhatsApp Helpdesk</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="tt-expert-item">
                            <i class="fa fa-envelope"></i>
                            <div>
                                <div class="small" style="color: #94a3b8;">Email Desk</div>
                                <a href="mailto:info@tibettrekkingtour.com">info@tibettrekkingtour.com</a>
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
                    <div class="col-12 col-sm-6 col-lg-4 mb-3">
                        <a href="{{ route('destinations.index') }}" class="tt-region-chip">
                            <span>Lhasa &amp; Potala Palace</span>
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4 mb-3">
                        <a href="{{ route('destinations.index') }}" class="tt-region-chip">
                            <span>Mount Kailash &amp; Manasarovar</span>
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4 mb-3">
                        <a href="{{ route('destinations.index') }}" class="tt-region-chip">
                            <span>Everest North Base Camp</span>
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4 mb-3 mb-lg-0">
                        <a href="{{ route('destinations.index') }}" class="tt-region-chip">
                            <span>Shigatse &amp; Gyantse</span>
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <a href="{{ route('destinations.index') }}" class="tt-region-chip">
                            <span>Namtso Lake &amp; Nyingchi</span>
                            <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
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
