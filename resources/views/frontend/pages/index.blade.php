@extends('frontend.layouts.app')

@section('hero')
    <div class="newslide">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <div class="swiper-slide" style="background-image:url(https://www.shikhar.com/images/slider/first-intro.jpg);">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">India's First Company to Offer Fully-Guided Mountaineering Expeditions</div>
                        <div class="subhead1">Pioneering Himalayan Adventures Since 1979</div>
                        <div class="ptxt">400+ Successful Expeditions | Unmatched Logistics | Legendary Leadership in the Indian Himalayas</div>
                        <div class="sbtns"><a href="https://www.shikhar.com/climbing-expeditions" target="_blank">Plan Your Adventure</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url(https://www.shikhar.com/images/slider/three-intro.jpg);">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">From Gentle Trails to Rugged Summits</div>
                        <div class="subhead1">Trek the Unseen Side of India</div>
                        <div class="ptxt">Step Into the Wild &ndash; Discover India&rsquo;s Most Breathtaking Trails and Untamed Beauty</div>
                        <div class="sbtns"><a href="https://www.shikhar.com/trekking-tours" target="_blank">Discover the Trails</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url(https://www.shikhar.com/images/slider/five-intro.jpg);">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Seven Continents. Seven Legends. One Dream</div>
                        <div class="subhead1">Summit the highest peak on each continent and etch your name into mountaineering history</div>
                        <div class="ptxt">With over 46 years of expedition excellence, we guide elite climbers to the highest peak on every continent. Join the legends. Create your legacy.</div>
                        <div class="sbtns"><a href="https://www.shikhar.com/climbing-the-seven-summits" target="_blank">Start Your Seven Summit Journey</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url(https://www.shikhar.com/images/slider/four-intro.jpg);">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">Dive Into Living Cultures &amp; Timeless Traditions</div>
                        <div class="subhead1">Experience the Soul of Incredible India</div>
                        <div class="ptxt">46 Years of Unmatched Expertise in Crafting Life-Changing Travel Experiences</div>
                        <div class="sbtns"><a href="https://www.shikhar.com/holidays-ideas" target="_blank">Discover Your Style of Travel</a></div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image:url(https://www.shikhar.com/images/slider/two-intro.jpg);">
                    <div class="backoverlay"></div>
                    <div class="offerslidernew">
                        <div class="head1">The Spiritual Heartbeat of India</div>
                        <div class="subhead1">Where Every Step Echoes Faith, Devotion &amp; Divine Energy</div>
                        <div class="ptxt"></div>
                        <div class="sbtns"><a href="https://www.shikhar.com/religious-spiritual-tours" target="_blank">Start Your Spiritual Experience</a></div>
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
    {{-- Find a Tour Search Bar --}}
    <div class="shi-searchbg sec-slide-effect">
        <div class="container">
            <form enctype="multipart/form-data" name="formnewsearch" method="post" action="https://www.shikhar.com/results">
                <ul class="shi-serblk">
                    <li class="shi-seahead">Find a Tour</li>
                    <li>
                        <select class="form-control" name="theme_id" id="theme_id">
                            <option value="0">Select Theme</option>
                            <option value="13">Activity Holidays</option>
                            <option value="7">Beach Tour Packages In India</option>
                            <option value="72">Climb Seven Summit Of India</option>
                            <option value="52">Climbing The Seven Summits</option>
                            <option value="8">Culture &amp; Heritage</option>
                            <option value="16">Cycling Trips</option>
                            <option value="17">Educational Tours</option>
                            <option value="73">Eight Thousand Meter Peaks</option>
                            <option value="31">Experiential Tours</option>
                            <option value="11">Fairs &amp; Festivals</option>
                            <option value="22">Fixed Departure 2027</option>
                            <option value="29">Golf Tours</option>
                            <option value="74">High Altitude Treks 2026</option>
                            <option value="35">Himalayan Climbing Expeditions</option>
                            <option value="25">Holidays Outside India</option>
                            <option value="93">India Honeymoon Tour Special</option>
                            <option value="98">International Climbing Expedition</option>
                            <option value="39">International Honeymoon</option>
                            <option value="2">Luxury Holiday &amp; Luxury Trains</option>
                            <option value="3">Luxury Trains Tour</option>
                            <option value="43">Mountaineering Course India</option>
                            <option value="20">Overland Safari's</option>
                            <option value="94">Packages For NRI</option>
                            <option value="83">Photography Tours</option>
                            <option value="28">Pilgrimage Tours</option>
                            <option value="38">Religious / Spiritual Tours</option>
                            <option value="10">River Cruise</option>
                            <option value="23">Special Interest Tours</option>
                            <option value="26">Special Offers For Expats In India</option>
                            <option value="14">Trekking And Hiking</option>
                            <option value="99">Tribal Tour In India</option>
                            <option value="71">Weekend Tours</option>
                            <option value="4">Wildlife Tour Packages In India</option>
                            <option value="36">Winter Treks</option>
                            <option value="1">Yoga And Wellness Tours</option>
                        </select>
                    </li>
                    <li>
                        <select class="form-control" name="page_id" id="page_id">
                            <option value="0">Select Destination</option>
                            <option value="54">America</option>
                            <option value="38">Andaman And Nicobar Islands</option>
                            <option value="15">Andhra Pradesh</option>
                            <option value="61">Antarctica</option>
                            <option value="55">Argentina</option>
                            <option value="21">Arunachal Pradesh</option>
                            <option value="22">Assam</option>
                            <option value="58">Australia</option>
                            <option value="43">Bhutan</option>
                            <option value="28">Bihar</option>
                            <option value="37">Chhattisgarh</option>
                            <option value="6">Delhi</option>
                            <option value="33">Goa</option>
                            <option value="32">Gujarat</option>
                            <option value="12">Haryana</option>
                            <option value="10">Himachal Pradesh</option>
                            <option value="49">Indonesia</option>
                            <option value="16">Karnataka</option>
                            <option value="9">Kashmir</option>
                            <option value="17">Kerala</option>
                            <option value="14">Ladakh</option>
                            <option value="36">Madhya Pradesh</option>
                            <option value="34">Maharashtra</option>
                            <option value="47">Maldives</option>
                            <option value="31">Meghalaya</option>
                            <option value="24">Nagaland</option>
                            <option value="41">Nepal</option>
                            <option value="27">Odisha</option>
                            <option value="20">Pondicherry</option>
                            <option value="13">Punjab</option>
                            <option value="7">Rajasthan</option>
                            <option value="62">Russia</option>
                            <option value="26">Sikkim</option>
                            <option value="18">Tamil Nadu</option>
                            <option value="45">Tanzania Kilimanjaro</option>
                            <option value="67">Thailand</option>
                            <option value="65">Tibet</option>
                            <option value="63">Turkey</option>
                            <option value="51">United Arab Emirates</option>
                            <option value="8">Uttar Pradesh</option>
                            <option value="11">Uttarakhand</option>
                            <option value="25">West Bengal</option>
                        </select>
                    </li>
                    <li>
                        <select class="form-control" id="days" name="days">
                            <option value="0">Select Days / Nights</option>
                            <option value="1">Upto 3 Days Packages</option>
                            <option value="2">4-7 Days Packages</option>
                            <option value="3">8-12 Days Packages</option>
                            <option value="4">13-16 Days Packages</option>
                            <option value="5">17-21 Days Packages</option>
                            <option value="6">22-30 Days Packages</option>
                        </select>
                    </li>
                    <li>
                        <select class="form-control" name="destination_of_month_id" id="destination_of_month_id">
                            <option value="0">Select Departure</option>
                            <option value="1">January</option>
                            <option value="2">February</option>
                            <option value="3">March</option>
                            <option value="4">April</option>
                            <option value="5">May</option>
                            <option value="6">June</option>
                            <option value="7">July</option>
                            <option value="8">August</option>
                            <option value="9">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                        </select>
                    </li>
                    <li>
                        <input type="submit" value="Submit" class="shi-btn">
                    </li>
                </ul>
            </form>
        </div>
    </div>

    {{-- Travel That Matches Your Mood --}}
    <div class="shi-toppacknew sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt">Travel That Matches Your Mood</div>
            <div class="shi-subheadtxt">Whether you&rsquo;re a seeker, a summit-chaser, a culture lover, or a curious learner &ndash; we have a travel theme just for you</div>

            <div class="row martop40">
                <div class="popupsliderblk">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="https://www.shikhar.com/tribal-tour-in-india" target="_blank" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Tribal Tour In India</div>
                                        </div>
                                        <img src="https://www.shikhar.com/images/themes/tribal-tour-in-india-home.jpg" alt="Tribal Tour In India" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="https://www.shikhar.com/international-climbing-expedition" target="_blank" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">International Climbing Expedition</div>
                                        </div>
                                        <img src="https://www.shikhar.com/images/themes/international-climbing-expedition-home.jpg" alt="International Climbing Expedition" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="https://www.shikhar.com/religious-spiritual-tours" target="_blank" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Religious / Spiritual Tours</div>
                                        </div>
                                        <img src="https://www.shikhar.com/images/themes/religious-spiritual-tours-home.jpg" alt="Religious / Spiritual Tours" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="https://www.shikhar.com/climbing-the-seven-summits" target="_blank" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Climbing The Seven Summits</div>
                                        </div>
                                        <img src="https://www.shikhar.com/images/themes/climbing-the-seven-summits-home.jpg" alt="Climbing The Seven Summits" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="https://www.shikhar.com/education-tours" target="_blank" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Educational Tours</div>
                                        </div>
                                        <img src="https://www.shikhar.com/images/themes/education-tours-home.jpg" alt="Educational Tours" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="https://www.shikhar.com/luxury-holiday" target="_blank" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Luxury Holiday &amp; Luxury Trains</div>
                                        </div>
                                        <img src="https://www.shikhar.com/images/themes/luxury-holiday-home.jpg" alt="Luxury Holiday & Luxury Trains" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="https://www.shikhar.com/wildlife-tours" target="_blank" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Wildlife Tour Packages In India</div>
                                        </div>
                                        <img src="https://www.shikhar.com/images/themes/wildlife-tours-home.jpg" alt="Wildlife Tour Packages In India" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="https://www.shikhar.com/experiential-tours" target="_blank" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Experiential Tours</div>
                                        </div>
                                        <img src="https://www.shikhar.com/images/themes/experiential-tours-home.jpg" alt="Experiential Tours" />
                                    </a>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="edublk">
                                    <a href="https://www.shikhar.com/culture-heritage" target="_blank" style="display: block; position: relative; z-index: 4;">
                                        <div class="overleynew">
                                            <div class="thhead">Culture &amp; Heritage</div>
                                        </div>
                                        <img src="https://www.shikhar.com/images/themes/culture-heritage-home.jpg" alt="Culture & Heritage" />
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

    {{-- Trending Travel Experiences --}}
    <div class="shi-onpack sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt"><span style="font-size: 80%;">Trending Travel Experiences</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Popular trips our travelers are booking right now.</span></div>

            <ul class="tourlist">
                <li>
                    <div class="tourinner">
                        <a href="https://www.shikhar.com/mount-aconcagua-expedition-sti571">
                            <img src="https://www.shikhar.com/images/tours/mount-aconcagua-expedition-intro.jpg" alt="Aconcagua Mountain Climbing Expedition" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">20 Days / 19 Nights</div>
                            <div class="shi-theadinner"><a href="https://www.shikhar.com/mount-aconcagua-expedition-sti571">Aconcagua Mountain Climbing Expedition</a></div>
                            <p class="shi-textinner">Mendoza - Penitentes - Plaza Argentina - Plaza de Mulas - Mendoza</p>
                            <a href="https://www.shikhar.com/mount-aconcagua-expedition-sti571" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="https://www.shikhar.com/phu-quoc-island-tour-sti701">
                            <img src="https://www.shikhar.com/images/tours/phu-quoc-island-tour-intro.jpg" alt="Phu Quoc Island Tour" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">6 Days / 5 Nights</div>
                            <div class="shi-theadinner"><a href="https://www.shikhar.com/phu-quoc-island-tour-sti701">Phu Quoc Island Tour - 6 Days And 5 Nights</a></div>
                            <p class="shi-textinner">Grand World &rarr; Vinpearl Safari &rarr; VinWonders &rarr; Sunset Town &amp; Kiss Bridge &rarr; 4 Island Speedboat Tour</p>
                            <a href="https://www.shikhar.com/phu-quoc-island-tour-sti701" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="https://www.shikhar.com/hornbill-festival-nagaland-sti140">
                            <img src="https://www.shikhar.com/images/tours/hornbill-festival-nagaland-intro.jpg" alt="Hornbill Festival Tour Package - Nagaland" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">9 Days / 8 Nights</div>
                            <div class="shi-theadinner"><a href="https://www.shikhar.com/hornbill-festival-nagaland-sti140">Hornbill Festival Tour Package - Nagaland</a></div>
                            <p class="shi-textinner">Kolkata - Dimapur - Kohima - Mokokchung - Mon - Dibrugarh - Kolkata</p>
                            <a href="https://www.shikhar.com/hornbill-festival-nagaland-sti140" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    {{-- High-Altitude Adventures & Cultural Trails --}}
    <div class="shi-toppack sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt"><span style="font-size: 80%;">High-Altitude Adventures &amp; Cultural Trails</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Explore legendary peaks, remote trails, and once-in-a-lifetime expeditions led by expert guides</span></div>

            <ul class="tourlist">
                <li>
                    <div class="tourinner">
                        <a href="https://www.shikhar.com/mount-kun-expedition-7077m-sti130">
                            <img src="https://www.shikhar.com/images/tours/mount-kun-expedition-7077m-newhome.jpg" alt="Mount Kun Expedition" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">24 Days / 23 Nights</div>
                            <div class="shi-theadinner"><a href="https://www.shikhar.com/mount-kun-expedition-7077m-sti130">Mount Kun Expedition (7077 M | 23218 Ft)</a></div>
                            <p class="shi-textinner">Delhi - Leh - Kargil - Parkachik - Shafat Nala - Base Camp - Summit - Base Camp - Kargil - Leh - Delhi</p>
                            <a href="https://www.shikhar.com/mount-kun-expedition-7077m-sti130" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li class="applytri">
                    <div class="tourinner">
                        <a href="https://www.shikhar.com/markha-valley-trek-sti613">
                            <img src="https://www.shikhar.com/images/tours/markha-valley-winter-trek-newhome.jpg" alt="Markha Valley Trek" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">7 Days / 6 Nights</div>
                            <div class="shi-theadinner"><a href="https://www.shikhar.com/markha-valley-trek-sti613">Markha Valley Trek - Cost And Itinerary Of Markha Valley</a></div>
                            <p class="shi-textinner">Leh - Chilling - Skiu - Sara &ndash; Markha Village - Skiu &ndash; Chilling &ndash; Leh</p>
                            <a href="https://www.shikhar.com/markha-valley-trek-sti613" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="https://www.shikhar.com/mount-nun-expedition-7135-m-sti114">
                            <img src="https://www.shikhar.com/images/tours/mount-nun-expedition-7135-m-newhome.jpg" alt="Mount Nun Climbing Expedition" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">24 Days / 23 Nights</div>
                            <div class="shi-theadinner"><a href="https://www.shikhar.com/mount-nun-expedition-7135-m-sti114">Mount Nun Climbing Expedition (7135 M | 23409 Ft)</a></div>
                            <p class="shi-textinner">Delhi - Leh - Kargil - Tangol - Base Camp - Summit Mt Nun - Base Camp - Tangol - Kargil - Leh - Delhi</p>
                            <a href="https://www.shikhar.com/mount-nun-expedition-7135-m-sti114" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
            </ul>

            <div class="viewallblk">
                <a href="https://www.shikhar.com/climbing-expeditions" class="shi-btn btncol">Explore India</a>
            </div>
        </div>
    </div>

    {{-- Top Experiential Tours in India --}}
    <div class="shi-toppackother sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt"><span style="font-size: 80%;">Top Experiential Tours in India</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Uncover the Heart of India Through Curated, Authentic Experiences</span></div>

            <ul class="tourlist">
                <li>
                    <div class="tourinner">
                        <a href="https://www.shikhar.com/kerala-the-treasure-land-sti105">
                            <img src="https://www.shikhar.com/images/tours/kerala-the-treasure-land-intro.jpg" alt="Splendour Of Kerala" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">7 Days / 6 Nights</div>
                            <div class="shi-theadinner"><a href="https://www.shikhar.com/kerala-the-treasure-land-sti105">Splendour Of Kerala</a></div>
                            <p class="shi-textinner">Cochin - Munnar - Periyar - Kovalam - Trivandrum</p>
                            <a href="https://www.shikhar.com/kerala-the-treasure-land-sti105" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li class="applytri">
                    <div class="tourinner">
                        <a href="https://www.shikhar.com/rajasthan-camel-safari-tour-sti101">
                            <img src="https://www.shikhar.com/images/tours/rajasthan-camel-safari-tour-intro.jpg" alt="Rajasthan Camel Safari Tour" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">16 Days / 15 Nights</div>
                            <div class="shi-theadinner"><a href="https://www.shikhar.com/rajasthan-camel-safari-tour-sti101">Rajasthan Camel Safari Tour</a></div>
                            <p class="shi-textinner">Delhi - Mandawa - Bikaner - Jaisalmer - Sand dunes - Kanoi - Masoordi - Deegasar - Amarsagar - Jaisalmer - Jodhpur - Jaipur</p>
                            <a href="https://www.shikhar.com/rajasthan-camel-safari-tour-sti101" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="tourinner">
                        <a href="https://www.shikhar.com/meghalaya-tour-sti396">
                            <img src="https://www.shikhar.com/images/tours/meghalaya-tour-intro.jpg" alt="Meghalaya Tour" />
                        </a>
                        <div class="shi-tourcontentblk">
                            <div class="shi-durationinner">4 Days / 3 Nights</div>
                            <div class="shi-theadinner"><a href="https://www.shikhar.com/meghalaya-tour-sti396">Meghalaya Tour</a></div>
                            <p class="shi-textinner">Guwahati - Cherrapunjee - Shillong - Dawki - Mawlynnong</p>
                            <a href="https://www.shikhar.com/meghalaya-tour-sti396" class="shi-btn btncol">Book Now</a>
                        </div>
                    </div>
                </li>
            </ul>

            <div class="viewallblk">
                <a href="https://www.shikhar.com/experiential-tours" class="shi-btn btncol">Explore Packages</a>
            </div>
        </div>
    </div>

    {{-- Why Travelers Choose Shikhar --}}
    <div class="shi-tourpackages">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6"></div>
                <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 shi-padleft">
                    <div class="shi-tourheadtxt"><span style="font-size: 80%;">Why Travelers from Around the World Choose Shikhar</span></div>
                    <div class="shi-subtourheadtxt"><span style="font-size: 70%;">More than travel &ndash; we deliver experiences crafted with passion, precision, and a personal touch</span></div>
                    <ul class="shi-stourtxt">
                        <li>&#x1F9ED; <strong>Decades of Trusted Experience</strong><br>Delivering unforgettable travel experiences since 1979.</li>
                        <li>&#x1F3AF; <strong>Trusted by 100,000+ Travelers</strong><br>Foreign embassies, mountaineers, students &amp; explorers.</li>
                        <li>&#x1F3DE;&#xFE0F; <strong>Authentic, Local Experiences</strong><br>Deep cultural insights, offbeat trails, and real connections.</li>
                        <li>&#x26F0;&#xFE0F; <strong>Experts in the Himalayas &amp; Beyond</strong><br>India&rsquo;s first guided mountaineering &amp; expedition company.</li>
                        <li>&#x1F4BC; <strong>Full-Service Logistics Support</strong><br>From visa help to gear to guides&mdash;every detail managed.</li>
                        <li>&#x1F310; <strong>Global Standards, Indian Hospitality</strong><br>Safe, smooth, and unforgettable.</li>
                    </ul>
                    <ul class="shi-tlist"></ul>
                    <div class="shi-destibtnblk">
                        <a href="https://www.shikhar.com/packages" class="shi-btn">View All Packages</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Discover India's Best-Kept Secrets --}}
    <div class="shi-destinationpkg sec-slide-effect">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt"><span style="font-size: 80%;">Discover India&rsquo;s Best-Kept Secrets</span></div>
            <div class="shi-subheadtxt"><span style="font-size: 70%;">Carefully crafted India tours blending cultural depth, natural beauty, and unforgettable experiences</span></div>

            <ul class="shi-destinationlist">
                <li>
                    <div class="shi-destiblk">
                        <div class="shi-destiheading">
                            <a href="https://www.shikhar.com/kerala-tours">Kerala</a>
                        </div>
                        <div class="imgblk">
                            <a href="https://www.shikhar.com/kerala-tours">
                                <img src="https://www.shikhar.com/images/destinations/kerala-tours-intro.jpg" alt="Kerala" />
                            </a>
                        </div>
                        <p>Kerala adores exclusive topographical features that have made it one of the most popular tourist destinations in Asia. An...</p>
                        <div class="shi-stip">
                            <div class="blk"><a href="https://www.shikhar.com/kerala-tours">View All Packages</a></div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="shi-destiblk">
                        <div class="shi-destiheading">
                            <a href="https://www.shikhar.com/meghalaya-tours">Meghalaya</a>
                        </div>
                        <div class="imgblk">
                            <a href="https://www.shikhar.com/meghalaya-tours">
                                <img src="https://www.shikhar.com/images/destinations/meghalaya-tours-intro.jpg" alt="Meghalaya" />
                            </a>
                        </div>
                        <p>Here's good news for monsoon lovers, avail great discounts on Meghalaya tour packages that will take you deep in the heart of...</p>
                        <div class="shi-stip">
                            <div class="blk"><a href="https://www.shikhar.com/meghalaya-tours">View All Packages</a></div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="shi-destiblk">
                        <div class="shi-destiheading">
                            <a href="https://www.shikhar.com/karnataka-tours">Karnataka</a>
                        </div>
                        <div class="imgblk">
                            <a href="https://www.shikhar.com/karnataka-tours">
                                <img src="https://www.shikhar.com/images/destinations/karnataka-tours-intro.jpg" alt="Karnataka" />
                            </a>
                        </div>
                        <p>This state adorns the southwestern coastlines of India. The famous IT hub of India, Bangalore, a city also well known for its...</p>
                        <div class="shi-stip">
                            <div class="blk"><a href="https://www.shikhar.com/karnataka-tours">View All Packages</a></div>
                        </div>
                    </div>
                </li>
            </ul>

            <div class="viewallblk">
                <a href="https://www.shikhar.com/destinations" class="shi-btn btncol">View All Destinations</a>
            </div>
        </div>
    </div>

    {{-- Our Core B2B Services --}}
    <div class="shi-bestservices sec-slide-effect">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt colyellow">Our Core B2B Services</div>
            <div class="shi-subheadtxt colwhite">Partner with Us for Seamless Travel Solution</div>
            <div class="row">
                <div class="col-sm-12 col-md-6 col-lg-6">
                    <ul class="shi-servicelist">
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-briefcase fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Dedicated Tour Management</div>
                                <p>Our experienced tour directors work closely with your team to design tailored itineraries that align with your clients&rsquo; needs, ensuring smooth execution from planning to post-travel follow-up</p>
                            </div>
                        </li>
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-arrows-h fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Account-Based Service</div>
                                <p>We provide one-on-one service to our B2B partners, offering dedicated account managers who understand your market, booking patterns, and specific preferences to deliver consistent results</p>
                            </div>
                        </li>
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-users fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Tailor-Made Packages for FITs &amp; Groups</div>
                                <p>Whether you're catering to individual travelers or large groups, we provide fully customizable tour packages. Select from our pre-designed programs or collaborate with us to create unique offerings under your brand</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-6">
                    <ul class="shi-servicelist">
                        <li>
                            <div class="shi-imgiconblk"><img src="https://www.shikhar.com/images/icons/luxurytrains.png" alt="Luxury Trains" /></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Fixed Departures</div>
                                <p>Access our catalog of fixed departure tours across India professionally managed and competitively priced to enhance your product range with minimal effort</p>
                            </div>
                        </li>
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-plane fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Consolidated Ticketing Services</div>
                                <p>We offer streamlined ticketing solutions for domestic and international air and train travel. Our systems enable quick fare comparisons, seat availability checks, and hassle-free bookings</p>
                            </div>
                        </li>
                        <li>
                            <div class="shi-imgiconblk"><i class="fa fa-key fa-4x" aria-hidden="true"></i></div>
                            <div class="shi-txtrightblk">
                                <div class="htxt">Global Hotel Contracting</div>
                                <p>Tap into our wide network of contracted hotels in India and abroad. We provide competitive rates, real-time availability, and reliable reservation management, saving you time and maximizing your margins</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- A Legacy of Happy Customer --}}
    <div class="shi-customersreview sec-slide-effect">
        <div class="container sec-slide-effect">
            <div class="shi-headtxt colyellow">A Legacy of Happy Customer</div>
            <div class="shi-subheadtxt colwhite">Travel in Good Company</div>
            <div class="container-fluid bg-body-tertiary py-3">
                <div id="testimonialCarousel" class="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="card shadow-sm rounded-3">
                                <div class="quotes display-2 text-body-tertiary"><i class="bi bi-quote"></i></div>
                                <div class="card-body">
                                    <p class="card-text">"Very good and exceptionally strong guides at Satopanth 2024. Very good ratio to climbers. Good food during all the expedition. Good relation between service and price. Recommend Shikhar Travels!"</p>
                                    <div class="d-flex align-items-center pt-2">
                                        <img src="https://www.shikhar.com/images/profile.jpg" alt="José Rivadeneira">
                                        <div>
                                            <h5 class="card-title fw-bold">Jos&eacute; Rivadeneira</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="card shadow-sm rounded-3">
                                <div class="quotes display-2 text-body-tertiary"><i class="bi bi-quote"></i></div>
                                <div class="card-body">
                                    <p class="card-text">"August 2024 expedition mount nun: the agency provided me with excellent pre- and post-trip assistance, very comfortable accommodations, excellent transportation service as well as the group to base camp, guide and sherpa were very good in managing the expedition given the weather conditions were not always..."</p>
                                    <div class="d-flex align-items-center pt-2">
                                        <img src="https://www.shikhar.com/images/profile.jpg" alt="Daniela Cason">
                                        <div>
                                            <h5 class="card-title fw-bold">Daniela Cason</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="card shadow-sm rounded-3">
                                <div class="quotes display-2 text-body-tertiary"><i class="bi bi-quote"></i></div>
                                <div class="card-body">
                                    <p class="card-text">"During my recent Mount Nun expedition with Shikhar Travels, I had an exceptionally positive experience. Every aspect of the expedition was well organized and executed, from the quality of food and hotel management to the exceptional support provided by the cooking staff Kishan ji and Ashu, Sherpas, porters,..."</p>
                                    <div class="d-flex align-items-center pt-2">
                                        <img src="https://www.shikhar.com/images/profile.jpg" alt="Shree (Shristi Sharma)">
                                        <div>
                                            <h5 class="card-title fw-bold">Shree (Shristi Sharma)</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="card shadow-sm rounded-3">
                                <div class="quotes display-2 text-body-tertiary"><i class="bi bi-quote"></i></div>
                                <div class="card-body">
                                    <p class="card-text">"It was our first visit in India. Shikhar travels organized our trip &ldquo;golden triangle&rdquo; perfectly. It was a good choice of places of interest and a choice of qualified guides and hotels. But more than that we enjoyed our trip with our driver Sanjeev - he did not only drive us perfectly from one place to the..."</p>
                                    <div class="d-flex align-items-center pt-2">
                                        <img src="https://www.shikhar.com/images/profile.jpg" alt="Annette Krause-Thiel">
                                        <div>
                                            <h5 class="card-title fw-bold">Annette Krause-Thiel</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="card shadow-sm rounded-3">
                                <div class="quotes display-2 text-body-tertiary"><i class="bi bi-quote"></i></div>
                                <div class="card-body">
                                    <p class="card-text">"Very helpful full service agent arranged our 14 days India trip from Kerala to Karshmir. Very responsive communication via WhatsApp. Thanks to Sushila to help us throughout the entire journey."</p>
                                    <div class="d-flex align-items-center pt-2">
                                        <img src="https://www.shikhar.com/images/profile.jpg" alt="Qiru Zhou">
                                        <div>
                                            <h5 class="card-title fw-bold">Qiru Zhou</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="card shadow-sm rounded-3">
                                <div class="quotes display-2 text-body-tertiary"><i class="bi bi-quote"></i></div>
                                <div class="card-body">
                                    <p class="card-text">"Shikkar Travel smoothly arranged a lovely 10 day trip for my husband and me to the 25th annual Hornbill Festival in Nagaland, India. All lodging, transportation, and 3 meals daily plus a driver and guides meeting our flights were provided by Shikkar. Our driver and guides in Kolkata and throughout Nagaland..."</p>
                                    <div class="d-flex align-items-center pt-2">
                                        <img src="https://www.shikhar.com/images/profile.jpg" alt="Sheila Mahoney">
                                        <div>
                                            <h5 class="card-title fw-bold">Sheila Mahoney</h5>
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

    {{-- Quick Enquiry --}}
    <div class="shi-addressform sec-slide-effect">
        <div class="container">
            <div class="shi-headtxt colyellow">Quick Enquiry</div>
            <form enctype="multipart/form-data" method="post" action="https://www.shikhar.com/quickdbnew.php" name="quickform" autocomplete="off" role="form" id="quickform">
                <input type="hidden" name="reffer_url" value="{{ url()->current() }}">
                <input type="hidden" value="shikhar.com" name="sitename">
                <input type="hidden" value="quick-query" name="refva">

                <ul class="shi-quickform">
                    <li>
                        <div class="shi-frm">
                            <input type="text" name="fullname" id="fullname" pattern="[A-Za-z0-9 ]+" placeholder="Enter Your Name" class="form-control" value="" required="required" />
                        </div>
                        <div class="shi-frm">
                            <input type="email" value="" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$" id="txtEmail" name="txtEmail" placeholder="Enter Your Email" class="form-control" autocomplete="off" required="required" />
                        </div>
                    </li>
                    <li>
                        <div class="shi-frm">
                            <input value="" pattern="[6789][0-9]{9}" minlength="10" maxlength="10" id="txtMobile" type="text" name="txtMobile" class="form-control" placeholder="Enter Your Mobile" onkeypress="return isNumber(event)" autocomplete="off" required="required" />
                        </div>
                        <div class="shi-frm">
                            <select name="country" id="country" class="form-control" required="required">
                                <option selected="" value="">Select Your Country</option>
                                <option value="Afghanistan">Afghanistan</option>
                                <option value="Australia">Australia</option>
                                <option value="Bhutan">Bhutan</option>
                                <option value="Brazil">Brazil</option>
                                <option value="Canada">Canada</option>
                                <option value="China">China</option>
                                <option value="France">France</option>
                                <option value="Germany">Germany</option>
                                <option value="India">India</option>
                                <option value="Indonesia">Indonesia</option>
                                <option value="Italy">Italy</option>
                                <option value="Japan">Japan</option>
                                <option value="Malaysia">Malaysia</option>
                                <option value="Nepal">Nepal</option>
                                <option value="Netherlands">Netherlands</option>
                                <option value="New Zealand">New Zealand</option>
                                <option value="Russia">Russia</option>
                                <option value="Singapore">Singapore</option>
                                <option value="South Africa">South Africa</option>
                                <option value="Spain">Spain</option>
                                <option value="Sri Lanka">Sri Lanka</option>
                                <option value="Switzerland">Switzerland</option>
                                <option value="Thailand">Thailand</option>
                                <option value="United Arab Emirates">United Arab Emirates</option>
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="United States">United States</option>
                                <option value="Vietnam">Vietnam</option>
                            </select>
                        </div>
                    </li>
                    <li>
                        <textarea class="form-control" id="txt_box" pattern="[A-Za-z0-9 ]+" maxlength="60" rows="4" placeholder="Enter Your Query" name="txt_box" required="required"></textarea>
                    </li>
                    <li>
                        <input type="submit" id="submit-btn" name="submit" class="shi-btn" />
                    </li>
                </ul>
            </form>
        </div>
    </div>

    {{-- Contact & Social Strip --}}
    <div class="shi-addresscolor">
        <div class="shi-addressicon"><i class="fa fa-map-marker fa-5x" aria-hidden="true"></i></div>
        <div class="container">
            <ul class="shi-contactlist">
                <li>
                    <div class="imgicon"><img src="https://www.shikhar.com/images/icons/email.png" alt="Email" /></div>
                    <div class="shi-contactdetail">
                        <span>Email</span>
                        <a href="mailto:tours@shikhar.com">tours@shikhar.com</a><br />
                    </div>
                </li>
                <li>
                    <div class="imgicon"><img src="https://www.shikhar.com/images/icons/mobile.png" alt="Call Us" /></div>
                    <div class="shi-contactdetail">
                        <span>Call Us</span>
                        +91 9717891151
                    </div>
                </li>
                <li>
                    <div class="imgicon"><img src="https://www.shikhar.com/images/icons/maps.png" alt="Address" /></div>
                    <div class="shi-contactdetail">
                        <span>Address</span>
                        Shikhar Travels India Pvt. Ltd.<br />
                        M-66 Ground Floor, Lajpat Nagar-2,<br />
                        New Delhi-110024, India
                    </div>
                </li>
            </ul>

            <div class="setblk">
                <div class="rhead">Customer Review</div>
                <ul class="stbnlik">
                    <li><a href="https://www.trustpilot.com/review/shikhar.com" target="_blank">Trustpilot</a></li>
                    <li>|</li>
                    <li><a href="https://www.tripadvisor.in/Attraction_Review-g304551-d6540395-Reviews-Shikhar_Travels-New_Delhi_National_Capital_Territory_of_Delhi.html" target="_blank">Tripadvisor</a></li>
                    <li>|</li>
                    <li><a href="https://g.co/kgs/CyP1jQw" target="_blank">Google Reviews</a></li>
                </ul>
            </div>
        </div>

        <ul class="shi-btmsocal">
            <li><a href="https://www.facebook.com/ShikharTravelsIndia" target="_blank"><i class="fa fa-facebook fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="https://www.linkedin.com/company/shikhar-travels-india" target="_blank"><i class="fa fa-linkedin fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="https://x.com/ShikharIndia/" target="_blank"><i class="fa fa-twitter fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="https://www.youtube.com/channel/UCklsLnhac-yrpNt5Wm_f3WQ?view_as=subscriber" target="_blank"><i class="fa fa-youtube fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="https://www.pinterest.com/shikhartravels/" target="_blank"><i class="fa fa-pinterest fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="https://www.shikhar.com/blog/" target="_blank"><i class="fa fa-rss fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="https://www.instagram.com/shikhartravels/" target="_blank"><i class="fa fa-instagram fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="https://api.whatsapp.com/send?phone=9821088817&text=I%20would%20like%20to%20know%20more%21" target="_blank"><i class="fa fa-whatsapp fa-lg" aria-hidden="true"></i></a></li>
            <li><a href="mailto:tours@shikhar.com"><i class="fa fa-envelope fa-lg" aria-hidden="true"></i></a></li>
        </ul>
    </div>

    {{-- International And National Membership --}}
    <div class="shi-white-bg">
        <div class="container">
            <div class="shi-main-hdg">International And National Membership</div>
            <p class="shi-txtpar">Recognised by Ministry of Tourism, Government of India as Inbound Tour Operator &amp; Adventure Tour Operator. Registered with Indian Mountaineering Foundation.</p>
            <ul id="flexiselCompan">
                <li><a href="https://www.shikhar.com/brochure/ISO%20Certificate.pdf" target="_blank"><img src="https://www.shikhar.com/images/members/ISO.jpg" alt="ISO"></a></li>
                <li><a href="https://www.shikhar.com/brochure/ISO%20211012014.pdf" target="_blank"><img src="https://www.shikhar.com/images/members/Iso%20Adventure.jpg" alt="ISO Adventure"></a></li>
                <li><a rel="nofollow" href="https://www.toftigers.org/dmc/shikhar/" target="_blank"><img src="https://www.shikhar.com/images/members/toft.gif" alt="TOFTigers"></a></li>
                <li><a href="https://www.iata.org/" target="_blank" rel="nofollow"><img src="https://www.shikhar.com/images/members/iata.jpg" alt="IATA"></a></li>
                <li><a rel="nofollow" href="https://www.atoai.org/view-member/1804" target="_blank"><img src="https://www.shikhar.com/images/members/atoai1.jpg" alt="ATOAI"></a></li>
                <li><a rel="nofollow" href="https://www.indmount.org/IMF/listMember"><img src="https://www.shikhar.com/images/members/imf-logo.jpg" alt="IMF"></a></li>
                <li><a rel="nofollow" href="https://www.iato.in/" target="_blank"><img src="https://www.shikhar.com/images/members/iato.jpg" alt="IATO"></a></li>
                <li><a href="https://www.travelagentsofindia.com/" target="_blank" rel="nofollow"><img src="https://www.shikhar.com/images/members/taai.jpg" alt="TAAI"></a></li>
                <li><a rel="nofollow" href="https://www.adtoi.in/" target="_blank"><img src="https://www.shikhar.com/images/members/adtoi.jpg" alt="ADTOI"></a></li>
                <li><a href="https://membership.adventuretravel.biz/directory/72487c56727ce57037719465dee832a6" target="_blank" rel="nofollow"><img src="https://www.shikhar.com/images/members/advtraval.jpg" alt="Adventure Travel"></a></li>
                <li><a href="https://www.incredibleindia.gov.in/" target="_blank" rel="nofollow"><img src="https://www.shikhar.com/images/members/incredible%20india.jpg" alt="Incredible India"></a></li>
                <li><a href="https://my.rotary.org/en/domui/profile/b52b50d7-0fb0-46bb-87f2-895e5a0bf20e" target="_blank" rel="nofollow"><img src="https://www.shikhar.com/images/members/rotary.jpg" alt="Rotary"></a></li>
                <li><a href="https://www.ieia.in/front/associate_members/110" target="_blank" rel="nofollow"><img src="https://www.shikhar.com/images/members/ieia.jpg" alt="IEIA"></a></li>
                <li><a href="#" target="_blank" rel="nofollow"><img src="https://www.shikhar.com/images/members/icpb.jpg" alt="ICPB"></a></li>
                <li><a href="#" target="_blank" rel="nofollow"><img src="https://www.shikhar.com/images/members/OTOAI.jpg" alt="OTOAI"></a></li>
            </ul>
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
