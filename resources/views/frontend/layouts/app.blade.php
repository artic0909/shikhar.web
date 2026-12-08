<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Tibet Trekking Tour | Tibet Tour Packages, Kailash Yatra & Himalayan Expeditions')</title>
    <meta name="description" content="@yield('meta_description', 'Tibet Trekking Tour offers curated Tibet tour packages, Mount Kailash pilgrimages, Lhasa cultural journeys, and Everest North Base Camp overland expeditions.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Tibet Trekking Tour, Tibet tour packages, Mount Kailash yatra, Lhasa tours, Everest Base Camp Tibet, Himalayan trekking, Tibet travel permit')">

    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://www.shikhar.com/css/fonts.css">
    <link rel="stylesheet" href="https://www.shikhar.com/css/swiper.min.css">
    <link rel="stylesheet" href="https://www.shikhar.com/css/style.css?id=27.12">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css">

    <style type="text/css">
        .autocomplete-container {
            position: relative;
        }
        .ui-menu .ui-menu-item {
            border-bottom: 1px solid #dfdfdf;
            padding: 0px 0 7px;
            margin: 0 0 10px 0;
        }
        .ui-helper-hidden-accessible {
            display: none !important;
        }
        .goog-te-gadget-simple {
            background-color: #ecebf0 !important;
            border: 0 !important;
            font-size: 10pt;
            font-weight: 800;
            display: inline-block;
            padding: 7px 2px !important;
            cursor: pointer;
            zoom: 1;
            border-radius: 4px;
        }
        .goog-te-gadget-simple span {
            color: #3e3065 !important;
        }
        ul.spi-topright li {
            margin-right: 5px;
            font-size: 14px;
        }
        ul.shi-quickform li input.error,
        ul.shi-quickform li select.error,
        ul.shi-quickform li textarea.error {
            background: #f7ee1f !important;
        }
        ul.shi-quickform li label.error {
            display: none !important;
        }
        .headeblk {
            height: auto;
            min-height: 112px;
            padding: 6px 0;
        }
        .header-split {
            display: flex;
            align-items: center;
            width: 100%;
        }
        .header-main-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-right: 16px;
        }
        .header-main-logo img {
            height: 112px;
            width: auto;
            object-fit: contain;
            display: block;
        }
        .header-right-col {
            flex: 1 1 auto;
            min-width: 0;
        }
        .shi-top-b {
            padding-top: 2px;
            padding-bottom: 6px;
            margin-bottom: 4px;
        }
        .shi-top-b .row {
            align-items: center;
        }
        .shi-top-b ul.spi-topleft {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            white-space: nowrap;
            gap: 12px;
        }
        .shi-top-b ul.spi-topleft li {
            margin-right: 0;
            font-size: 14px;
        }
        .shi-top-b #searchInput.form-control {
            height: 34px;
            padding: 4px 12px;
            font-size: 13px;
        }
        .shi-top-b ul.spi-topright {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: nowrap;
            white-space: nowrap;
            gap: 10px;
        }
        .shi-top-b ul.spi-topright li {
            margin-right: 0;
            font-size: 14px;
        }
        .goog-te-gadget-simple {
            padding: 4px 6px !important;
            font-size: 12px !important;
        }
        .menubar .navbar {
            padding: 2px 0 0 0;
        }
        .menubar .navbar-expand-lg .navbar-collapse {
            padding-top: 4px !important;
        }
        .menubar .navbar-brand {
            padding: 0;
            margin-right: 12px;
            display: flex;
            align-items: center;
        }
        .menubar .navbar-brand img {
            height: 60px;
            width: auto;
            object-fit: contain;
        }
        @media (min-width: 992px) {
            .menubar .navbar-dark .navbar-nav {
                width: 100%;
                justify-content: flex-end;
            }
            .menubar .navbar-dark .navbar-nav .nav-link {
                white-space: nowrap;
                font-size: 12.5px;
                padding-left: 6px;
                padding-right: 6px;
            }
        }
        .shi-btmstrip img.footer-logo {
            max-height: 120px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
            margin-bottom: 12px;
        }
        /* Light Design Refresh, Color Shift & Responsive Polish */
        .headeblk {
            background: linear-gradient(135deg, #f6c431 0%, #eab308 100%) !important;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.12);
        }
        .shi-top-b {
            border-bottom: 3px solid #1e293b !important;
        }
        ul.spi-topleft li a,
        ul.spi-topright li a,
        .menubar .navbar-dark .navbar-nav .nav-link {
            color: #1e293b !important;
            font-weight: 600;
        }
        .menubar .navbar-dark .navbar-nav .nav-link:hover {
            color: #7c1d26 !important;
        }
        .shi-btn {
            background: #1e293b !important;
            color: #fbbf24 !important;
            border-radius: 6px;
            transition: all 0.25s ease;
        }
        .shi-btn:hover {
            background: #0f172a !important;
            color: #ffffff !important;
        }
        .shi-btn.btncol {
            background: #eab308 !important;
            color: #1e293b !important;
            font-weight: 700;
        }
        .shi-btn.btncol:hover {
            background: #1e293b !important;
            color: #fbbf24 !important;
        }
        .shi-btmstrip {
            background: linear-gradient(180deg, #f6c431 0%, #e6ab19 100%) !important;
            padding: 56px 0 44px !important;
        }
        .shi-ftrhead {
            color: #1e293b !important;
            font-size: 15px !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding-bottom: 8px;
            margin-bottom: 14px !important;
            border-bottom: 2px solid rgba(30, 41, 59, 0.22);
        }
        ul.shi-ftrlist li {
            margin-bottom: 7px !important;
        }
        ul.shi-ftrlist li a {
            color: #1e293b !important;
            font-weight: 500;
            font-size: 13.5px;
            transition: padding-left 0.2s ease, color 0.2s ease;
        }
        ul.shi-ftrlist li a:hover {
            color: #7c1d26 !important;
            padding-left: 4px;
        }
        .tt-footer-newsletter {
            background: #1e293b;
            color: #f8fafc;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.22);
        }
        .tt-footer-newsletter .form-control {
            height: 42px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(255, 255, 255, 0.95);
            font-size: 13.5px;
        }
        .tt-footer-social a {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #1e293b;
            color: #fbbf24;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .tt-footer-social a:hover {
            transform: translateY(-2px);
            background: #0f172a;
            color: #ffffff;
        }
        .shi-copyback {
            background: #1e293b !important;
            color: #e2e8f0 !important;
            padding: 18px 0 !important;
            margin: 0 !important;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 13.5px;
        }
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            height: auto !important;
            top: 0 !important;
        }
        body > .skiptranslate {
            display: none !important;
        }
        .shi-searchbg {
            background-image: none !important;
            background: linear-gradient(180deg, #1e293b 0%, #856318 52%, #eab308 85%, #f6c431 100%) !important;
            border-top: 3px solid #eab308;
            border-bottom: none;
            height: auto !important;
            padding: 28px 0 34px !important;
        }
        .tt-search-card {
            background: rgba(15, 23, 42, 0.86);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(251, 191, 36, 0.28);
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.25);
        }
        .tt-search-card .form-control {
            height: 44px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: #ffffff;
            color: #1e293b;
            font-size: 14px;
            font-weight: 500;
        }
        .tt-search-card .form-control:focus {
            border-color: #eab308;
            box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.25);
        }
        .shi-tourpackages {
            background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(30, 41, 59, 0.85) 100%), url('https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1800&q=80') !important;
            background-size: cover !important;
            background-position: center center !important;
            height: auto !important;
            padding: 72px 0 !important;
        }
        .tt-why-photo-wrap {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 44px rgba(0, 0, 0, 0.45);
            border: 3px solid rgba(251, 191, 36, 0.45);
        }
        .tt-why-photo-wrap img {
            width: 100%;
            height: 440px;
            object-fit: cover;
            display: block;
        }
        .tt-why-badge {
            position: absolute;
            bottom: 18px;
            left: 18px;
            background: rgba(15, 23, 42, 0.9);
            border-left: 4px solid #eab308;
            color: #f8fafc;
            padding: 12px 18px;
            border-radius: 8px;
        }
        .tt-why-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 18px;
        }
        .tt-why-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: rgba(234, 179, 8, 0.18);
            border: 1px solid rgba(234, 179, 8, 0.45);
            color: #fbbf24;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .shi-addressform {
            position: relative;
            background-image: linear-gradient(135deg, rgba(15, 23, 42, 0.82) 0%, rgba(30, 41, 59, 0.72) 100%), url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1800&q=80') !important;
            background-size: cover !important;
            background-position: center center !important;
            height: auto !important;
            padding: 72px 0 !important;
        }
        .tt-enquiry-wrap {
            max-width: 880px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.35);
            border-top: 5px solid #eab308;
        }
        .tt-enquiry-wrap .form-control {
            height: 46px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            color: #1e293b;
            background: #f8fafc;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .tt-enquiry-wrap textarea.form-control {
            height: auto;
            padding-top: 12px;
        }
        .tt-enquiry-wrap .form-control:focus {
            border-color: #eab308;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.2);
        }
        .tt-enquiry-submit {
            background: linear-gradient(135deg, #f6c431 0%, #eab308 100%);
            color: #1e293b;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 13px 34px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(234, 179, 8, 0.35);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .tt-enquiry-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(234, 179, 8, 0.45);
        }
        .shi-addresscolor {
            background: #1e293b !important;
            padding: 56px 0 42px !important;
            height: auto !important;
            margin-top: 0 !important;
        }
        .tt-contact-card {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            padding: 24px 20px;
            text-align: center;
            height: 100%;
            transition: background 0.25s ease, transform 0.25s ease;
        }
        .tt-contact-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-3px);
        }
        .tt-contact-icon {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f6c431 0%, #eab308 100%);
            color: #1e293b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 14px;
        }
        .tt-contact-card h6 {
            color: #fbbf24;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .tt-contact-card p,
        .tt-contact-card a {
            color: #e2e8f0;
            font-size: 14.5px;
            margin: 0;
        }
        .shi-durationinner {
            background: #1e293b;
            color: #fbbf24 !important;
            display: inline-block;
            padding: 3px 12px;
            border-radius: 999px;
            font-size: 12px !important;
            margin-bottom: 8px;
        }
        .shi-onpack {
            background: linear-gradient(180deg, #f6c431 0%, #eab308 100%) !important;
            padding: 64px 0 !important;
            height: auto !important;
        }
        .shi-toppack,
        .shi-toppackother {
            height: auto !important;
            padding: 64px 0 !important;
        }
        ul.tourlist {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin: 30px 0 0 0 !important;
            padding: 0 !important;
        }
        ul.tourlist li {
            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            float: none !important;
            margin: 0 !important;
            padding: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            display: flex !important;
        }
        ul.tourlist li.applytri::before,
        ul.tourlist li.applytri::after {
            display: none !important;
        }
        .tourinner {
            width: 100%;
            display: flex;
            flex-direction: column;
            height: 100%;
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .tourinner:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.14);
        }
        .shi-tourcontentblk {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            padding: 22px 18px 26px !important;
            text-align: center !important;
            height: auto !important;
        }
        .shi-tourcontentblk .shi-durationinner {
            margin-bottom: 10px;
        }
        .shi-tourcontentblk .shi-theadinner {
            font-size: 19px !important;
            font-weight: 700;
            line-height: 1.35;
            margin-bottom: 10px;
            min-height: 0 !important;
        }
        .shi-tourcontentblk .shi-theadinner a {
            color: #1e293b !important;
        }
        .shi-tourcontentblk .shi-theadinner a:hover {
            color: #b45309 !important;
        }
        .shi-tourcontentblk .shi-textinner {
            font-size: 14px !important;
            color: #555555 !important;
            margin-bottom: 20px !important;
            flex: 1;
            min-height: 0 !important;
        }
        .shi-tourcontentblk .shi-btn.btncol {
            display: inline-block;
            width: auto;
            margin-top: auto;
            padding: 9px 26px;
        }
        @media (max-width: 991.98px) {
            ul.tourlist,
            ul.shi-destinationlist {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }
        @media (max-width: 575.98px) {
            ul.tourlist,
            ul.shi-destinationlist {
                grid-template-columns: 1fr !important;
            }
        }
        /* Global Section Responsive Overrides */
        html, body {
            overflow-x: hidden !important;
            max-width: 100% !important;
        }
        .shi-toppacknew,
        .shi-destinationpkg,
        .shi-bestservices,
        .shi-customersreview,
        .shi-white-bg {
            height: auto !important;
            padding: 56px 0 !important;
        }
        .shi-bacbg {
            margin-top: 0 !important;
        }
        .popupsliderblk {
            width: 100% !important;
            overflow: hidden;
        }
        ul.shi-destinationlist {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin: 30px 0 0 0 !important;
            padding: 0 !important;
        }
        ul.shi-destinationlist li {
            width: 100% !important;
            float: none !important;
            margin: 0 !important;
            height: auto !important;
        }
        ul.shi-servicelist li {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 24px;
        }
        ul.shi-servicelist li .shi-imgiconblk {
            float: none !important;
            width: auto !important;
            flex-shrink: 0;
        }
        ul.shi-servicelist li .shi-txtrightblk {
            float: none !important;
            width: auto !important;
            flex: 1;
        }
        ul.shi-btmsocal {
            display: flex !important;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            padding: 0 15px !important;
        }
        .tourinner, .shi-destiblk, .edublk {
            border-radius: 12px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .tourinner:hover, .shi-destiblk:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.14);
        }
        .tourinner img, .shi-destiblk .imgblk img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        .edublk img {
            width: 100%;
            height: 260px;
            object-fit: cover;
        }
        .shi-btn {
            border-radius: 6px;
            transition: all 0.25s ease;
        }
        @media (max-width: 991.98px) {
            .headerbgnew {
                height: auto !important;
            }
            .headeblk {
                position: relative !important;
                height: auto !important;
            }
            .newslide,
            .newslide .swiper-container,
            .newslide .swiper-slide {
                height: 440px !important;
            }
            .offerslidernew {
                width: 100% !important;
                padding: 20px 18px !important;
            }
            .offerslidernew .head1 {
                font-size: clamp(1.45rem, 4vw, 2.2rem) !important;
                line-height: 1.25 !important;
            }
            .offerslidernew .subhead1 {
                font-size: clamp(1rem, 2.5vw, 1.3rem) !important;
            }
            .offerslidernew .ptxt {
                font-size: 13.5px !important;
            }
            .shi-headtxt {
                font-size: clamp(1.45rem, 3.5vw, 2rem) !important;
                line-height: 1.3 !important;
            }
            .shi-subheadtxt {
                font-size: 14px !important;
                line-height: 1.5 !important;
            }
            .shi-top-b ul.spi-topleft,
            .shi-top-b ul.spi-topright {
                justify-content: center;
                flex-wrap: wrap;
                gap: 8px;
            }
            .shi-searchbg {
                height: auto !important;
                padding: 20px 0 26px !important;
            }
            .tt-why-photo-wrap img {
                height: 300px !important;
            }
            .shi-padleft {
                padding-left: 15px !important;
            }
        }
        @media (max-width: 575.98px) {
            .newslide,
            .newslide .swiper-container,
            .newslide .swiper-slide {
                height: 360px !important;
            }
            .tt-enquiry-wrap {
                padding: 24px 16px !important;
            }
            .tt-why-photo-wrap img {
                height: 240px !important;
            }
            .shi-toppack,
            .shi-toppackother,
            .shi-onpack,
            .shi-toppacknew,
            .shi-destinationpkg,
            .shi-tourpackages,
            .shi-bestservices,
            .shi-customersreview,
            .shi-addressform,
            .shi-addresscolor {
                padding: 44px 0 !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="headerbgnew">
        <div class="headeblk">
            <div class="container">
                <div class="header-split">
                    <a class="header-main-logo d-none d-lg-flex" href="{{ route('home') }}">
                        <img src="{{ asset('logo.png') }}" alt="Tibet Trekking Tour logo" />
                    </a>
                    <div class="header-right-col">
                        @include('frontend.includes.topbar')
                        @include('frontend.includes.header')
                    </div>
                </div>
            </div>
        </div>
        @yield('hero')
    </div>

    @yield('content')

    @include('frontend.includes.footer')

    <script src="https://www.shikhar.com/js/jquery-1.12.2.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="https://www.shikhar.com/js/validator.js"></script>
    <script type="text/javascript" src="https://www.shikhar.com/js/jquery.flexisel.js"></script>
    <script src="https://www.shikhar.com/js/swiper.min.js"></script>

    <script type="text/javascript">
        $("#flexiselCompan").flexisel({
            visibleItems: 5,
            animationSpeed: 1000,
            autoPlay: true,
            autoPlaySpeed: 3000,
            pauseOnHover: true,
            enableResponsiveBreakpoints: true,
            responsiveBreakpoints: {
                portrait: {
                    changePoint: 481,
                    visibleItems: 1
                },
                landscape: {
                    changePoint: 767,
                    visibleItems: 2
                },
                tablet: {
                    changePoint: 1199,
                    visibleItems: 2
                }
            }
        });

        (function($) {
            "use strict";
            $('.next').click(function() { $('.carousel').carousel('next'); return false; });
            $('.prev').click(function() { $('.carousel').carousel('prev'); return false; });
        })(jQuery);

        function isNumber(evt) {
            evt = (evt) ? evt : window.event;
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
        }

        (function($) {
            $.fn.visible = function(partial) {
                var $t = $(this),
                    $w = $(window),
                    viewTop = $w.scrollTop(),
                    viewBottom = viewTop + $w.height(),
                    _top = $t.offset().top,
                    _bottom = _top + $t.height(),
                    compareTop = partial === true ? _bottom : _top,
                    compareBottom = partial === true ? _top : _bottom;

                return ((compareBottom <= viewBottom) && (compareTop >= viewTop));
            };
        })(jQuery);

        var win = $(window);
        var allMods = $(".sec-slide-effect");

        allMods.each(function(i, el) {
            var el = $(el);
            if (el.visible(true)) {
                el.addClass("already-visible");
            }
        });

        win.scroll(function() {
            allMods.each(function(i, el) {
                var el = $(el);
                if (el.visible(true)) {
                    el.addClass("come-in");
                }
            });
        });

        $(function() {
            $("#txt_box").keypress(function(event) {
                var ew = event.which;
                if (ew == 32) return true;
                if (48 <= ew && ew <= 57) return true;
                if (65 <= ew && ew <= 90) return true;
                if (97 <= ew && ew <= 122) return true;
                return false;
            });
        });

        $(document).ready(function() {
            var localTours = [
                "Lhasa & Potala Palace Tour",
                "Mount Kailash & Lake Manasarovar Yatra",
                "Everest North Base Camp Overland",
                "Kathmandu to Lhasa Friendship Highway",
                "Ganden to Samye Monastery Trek",
                "Namtso Heavenly Lake & Nyingchi"
            ];
            $("#searchInput").autocomplete({
                source: localTours,
                minLength: 1
            });
        });

        document.addEventListener("click", function(e) {
            let toggle = e.target.closest(".pay-toggle");
            if (toggle && window.innerWidth < 768) {
                e.preventDefault();
                let parent = toggle.closest(".pay-dropdown");
                parent.classList.toggle("active");
            }
        });
    </script>

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: "en,de,ja,es,it,sk,cs,fr",
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    @stack('scripts')
</body>
</html>
