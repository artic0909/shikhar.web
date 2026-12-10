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
        'all' => 'About Us',
        'our-story' => 'Our Story',
        'why-travel-with-us' => 'Why Travel With Us',
        'tibet-permit-guide' => 'Tibet Permit Guide',
        'altitude-safety' => 'Altitude & Safety',
    ];
    $section = $activeSection ?? 'all';
@endphp

@section('title', $pageTitles[$section] ?? 'About Us | Tibet Trekking Tour')

@section('content')
    <div class="bradcum">
        <div class="container">
            <div class="row">
                <ul id="breadcrumbs-one">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    @if($section !== 'all')
                        <li><a href="{{ route('about') }}">About Us</a></li>
                    @endif
                    <li><a href="#" class="current">{{ $breadcrumbLabels[$section] ?? 'About Us' }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="staicblk">
        <div class="container">
            <div class="frmblkleft">
                @if($section === 'all' || $section === 'our-story')
                    <div id="our-story" class="mb-5">
                        <h1>Our Story</h1>
                        <p><strong>A local Lhasa-based Tibet travel company &mdash; direct service and authentic journeys</strong></p>
                        <p>We are a locally owned and operated Tibet travel company rooted in Lhasa, founded and managed by native Tibetan guides with years of professional experience serving international travellers. Unlike large overseas resellers and online platforms that outsource trips to unknown local suppliers, we are the direct service provider for every journey we arrange.</p>
                        <p>Our team holds official tour guiding certificates and has travelled across every corner of Tibet: Lhasa, Lhoka, Shigatse, Nyingchi and the remote highlands of Ngari. We have built close, respectful connections with local monasteries, village communities, hotel owners and trusted drivers. We have first-hand knowledge of sacred pilgrimage sites, hidden valley trails, seasonal weather changes, road conditions and the cultural etiquette that makes a visit to Tibet meaningful and respectful.</p>
                        <p>Our passion is sharing authentic Tibetan culture, history and spiritual heritage with guests from around the world. We do not only create standard sightseeing checklists. We craft immersive experiences: quiet visits to ancient monasteries such as Samye, Mindrolling and Shadrubling, sunrise views over Yamdrok Lake, slow drives along the legendary G318 highway, photography tours of alpine lakes and glaciers, cycling adventures and long Ngari pilgrimage circuits around Mount Kailash.</p>
                        <p>We understand that travelling to the Tibetan plateau is more than a holiday. It is a once-in-a-lifetime journey into a unique way of life. Every itinerary we design is built around care for our guests, respect for local traditions and protection of the fragile highland environment. Whether you are a solo cultural traveller, a couple looking for a peaceful retreat, a photography enthusiast or a small pilgrimage group, we tailor each trip to your pace, interests and travel style.</p>
                        <p>From the moment you send your first enquiry until we see you safely depart from Lhasa airport or railway station, our local team stays with you. We handle all complicated paperwork, permits, transport, accommodation, monastery arrangements and on-trip support. Our mission is to help you experience the real Tibet, far from crowded, commercial tourist traps.</p>
                    </div>
                @endif

                @if($section === 'all' || $section === 'why-travel-with-us')
                    <div id="why-travel-with-us" class="mb-5">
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
                @endif

                @if($section === 'all' || $section === 'tibet-permit-guide')
                    <div id="tibet-permit-guide" class="mb-5">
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
                @endif

                @if($section === 'all' || $section === 'altitude-safety')
                    <div id="altitude-safety" class="mb-4">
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
                @endif
            </div>

            {{-- Right Sidebar (shikhar.com .frmblkright UI) --}}
            <div class="frmblkright">
                <div class="shi-backleft">
                    <div class="shileft-head">About Tibet Trekking Tour</div>
                    <ul class="shi-destilist">
                        <li><i class="fa fa-angle-double-right" aria-hidden="true"></i> <a href="{{ route('about') }}">All About Us &amp; Guides</a></li>
                        <li><i class="fa fa-angle-double-right" aria-hidden="true"></i> <a href="{{ route('about.our-story') }}">Our Story</a></li>
                        <li><i class="fa fa-angle-double-right" aria-hidden="true"></i> <a href="{{ route('about.why-travel-with-us') }}">Why Travel With Us</a></li>
                        <li><i class="fa fa-angle-double-right" aria-hidden="true"></i> <a href="{{ route('about.tibet-permit-guide') }}">Tibet Permit Guide</a></li>
                        <li><i class="fa fa-angle-double-right" aria-hidden="true"></i> <a href="{{ route('about.altitude-safety') }}">Altitude &amp; Safety Guide</a></li>
                    </ul>
                </div>

                <div class="shi-backleft">
                    <div class="shileft-head">Why Book With Us?</div>
                    <ul class="shi-destilist">
                        <li><i class="fa fa-check-square fa-lg"></i> Direct Local Lhasa Operator</li>
                        <li><i class="fa fa-check-square fa-lg"></i> Licensed Native Tibetan Guides</li>
                        <li><i class="fa fa-check-square fa-lg"></i> Transparent Pricing, No Middlemen</li>
                        <li><i class="fa fa-check-square fa-lg"></i> In-House Tibet &amp; Border Permits</li>
                        <li><i class="fa fa-check-square fa-lg"></i> Gradual Acclimatisation Routes</li>
                        <li><i class="fa fa-check-square fa-lg"></i> Medical Oxygen &amp; Pulse Oximeters</li>
                        <li><i class="fa fa-check-square fa-lg"></i> 24-Hour Local Emergency Support</li>
                    </ul>
                </div>

                <div class="shi-backleft">
                    <div class="shileft-head">Ask Our Experts</div>
                    <ul class="shi-destilist">
                        <li><i class="fa fa-phone-square fa-lg"></i> <a href="tel:+97715550198">+977 1 555 0198</a></li>
                        <li><i class="fa fa-whatsapp fa-lg"></i> <a href="#">WhatsApp Helpdesk</a></li>
                        <li><i class="fa fa-envelope fa-lg"></i> <a href="mailto:info@tibettrekkingtour.com">info@tibettrekkingtour.com</a></li>
                    </ul>
                </div>

                <div class="shi-backleft">
                    <div class="shileft-head">Top Tibet Regions</div>
                    <ul class="shi-destilist">
                        <li><i class="fa fa-angle-double-right" aria-hidden="true"></i> <a href="{{ route('home') }}">Lhasa &amp; Potala Palace</a></li>
                        <li><i class="fa fa-angle-double-right" aria-hidden="true"></i> <a href="{{ route('home') }}">Mount Kailash &amp; Manasarovar</a></li>
                        <li><i class="fa fa-angle-double-right" aria-hidden="true"></i> <a href="{{ route('home') }}">Everest North Base Camp</a></li>
                        <li><i class="fa fa-angle-double-right" aria-hidden="true"></i> <a href="{{ route('home') }}">Shigatse &amp; Gyantse</a></li>
                        <li><i class="fa fa-angle-double-right" aria-hidden="true"></i> <a href="{{ route('home') }}">Namtso Lake &amp; Nyingchi</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @include('frontend.includes.partners')
@endsection

@push('scripts')
    <script>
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
                576: { slidesPerView: 3, spaceBetween: 24 },
                768: { slidesPerView: 4, spaceBetween: 28 },
                1024: { slidesPerView: 6, spaceBetween: 32 }
            }
        });
    </script>
@endpush
