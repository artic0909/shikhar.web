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
        body {
            background-color: #ffffff;
            color: #1e293b;
        }
        .headeblk {
            background: #f9db54 !important;
            border-bottom: 1px solid rgba(30, 41, 59, 0.14);
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
        }
        .shi-top-b {
            border-bottom: 1px solid rgba(30, 41, 59, 0.18) !important;
        }
        .shi-top-b #searchInput.form-control {
            background: #ffffff;
            border: 1px solid rgba(30, 41, 59, 0.18);
            border-radius: 6px;
        }
        ul.spi-topleft li a,
        ul.spi-topright li a,
        .menubar .navbar-dark .navbar-nav .nav-link {
            color: #1e293b !important;
            font-weight: 600;
        }
        .menubar .navbar-dark .navbar-nav .nav-link:hover {
            color: #b45309 !important;
        }
        .menubar .navbar-dark .navbar-toggler {
            border-color: rgba(30, 41, 59, 0.25);
        }
        .menubar .navbar-dark .navbar-toggler-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba(30, 41, 59, 0.9)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
        }
        .shi-btn {
            background: #1e293b !important;
            color: #f9db54 !important;
            border-radius: 6px;
            transition: all 0.25s ease;
        }
        .shi-btn:hover {
            background: #0f172a !important;
            color: #ffffff !important;
        }
        .shi-btn.btncol {
            background: #f9db54 !important;
            color: #1e293b !important;
            font-weight: 700;
        }
        .shi-btn.btncol:hover {
            background: #1e293b !important;
            color: #f9db54 !important;
        }
        .shi-btmstrip {
            background: #f9db54 !important;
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
            border-bottom: 2px solid rgba(30, 41, 59, 0.2);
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
            background: #ffffff;
            color: #1e293b;
            border-radius: 14px;
            padding: 22px;
            border: 1px solid rgba(30, 41, 59, 0.12);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.1);
        }
        .tt-footer-newsletter .form-control {
            height: 42px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #1e293b;
            font-size: 13.5px;
        }
        .tt-footer-social a {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #1e293b;
            color: #f9db54;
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
            background: #f9db54 !important;
            color: #1e293b !important;
            padding: 18px 0 !important;
            margin: 0 !important;
            border-top: 1px solid rgba(30, 41, 59, 0.15);
            font-size: 13.5px;
            font-weight: 500;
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
            background: #f9db54 !important;
            border-top: 1px solid rgba(30, 41, 59, 0.12);
            border-bottom: 1px solid rgba(30, 41, 59, 0.12);
            height: auto !important;
            padding: 28px 0 34px !important;
        }
        .tt-search-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08);
        }
        .tt-search-card .form-control {
            height: 44px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #1e293b;
            font-size: 14px;
            font-weight: 500;
        }
        .tt-search-card .form-control:focus {
            border-color: #eab308;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(249, 219, 84, 0.35);
        }
        .shi-tourpackages {
            background: #f8fafc !important;
            background-image: none !important;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            height: auto !important;
            padding: 72px 0 !important;
        }
        .tt-why-photo-wrap {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.14);
            border: 3px solid #f9db54;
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
            background: rgba(255, 255, 255, 0.95);
            border-left: 4px solid #f9db54;
            color: #1e293b;
            padding: 12px 18px;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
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
            background: #fef9c3;
            border: 1px solid #f9db54;
            color: #92400e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .shi-addressform {
            position: relative;
            background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.38) 0%, rgba(248, 250, 252, 0.32) 100%), url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1800&q=80') !important;
            background-size: cover !important;
            background-position: center center !important;
            height: auto !important;
            padding: 72px 0 !important;
        }
        .tt-enquiry-wrap {
            max-width: 880px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 20px 44px rgba(15, 23, 42, 0.12);
            border-top: 5px solid #f9db54;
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
            box-shadow: 0 0 0 3px rgba(249, 219, 84, 0.35);
        }
        .tt-enquiry-submit {
            background: #f9db54;
            color: #1e293b;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 13px 34px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: none !important;
            transition: transform 0.2s, background 0.2s;
        }
        .tt-enquiry-submit:hover {
            transform: translateY(-2px);
            background: #f3ce2f;
            box-shadow: none !important;
        }
        .shi-addresscolor {
            background: #f9db54 !important;
            padding: 56px 0 42px !important;
            height: auto !important;
            margin-top: 0 !important;
            border-top: 1px solid rgba(30, 41, 59, 0.12);
            border-bottom: 1px solid rgba(30, 41, 59, 0.12);
        }
        .tt-contact-card {
            background: #ffffff;
            border: 1px solid rgba(30, 41, 59, 0.1);
            border-radius: 14px;
            padding: 24px 20px;
            text-align: center;
            height: 100%;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
            transition: background 0.25s ease, transform 0.25s ease;
        }
        .tt-contact-card:hover {
            background: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.1);
        }
        .tt-contact-icon {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #f9db54;
            color: #1e293b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 14px;
        }
        .tt-contact-card h6 {
            color: #1e293b;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .tt-contact-card p,
        .tt-contact-card a {
            color: #475569;
            font-size: 14.5px;
            margin: 0;
        }
        .shi-addresscolor .setblk {
            background: #ffffff !important;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
        }
        .shi-addresscolor .setblk .rhead {
            background: #1e293b !important;
            color: #f9db54 !important;
        }
        .shi-addresscolor ul.stbnlik li,
        .shi-addresscolor ul.stbnlik li a {
            color: #1e293b !important;
        }
        .shi-addresscolor ul.shi-btmsocal li a {
            background: #ffffff !important;
            color: #1e293b !important;
            border: 1px solid rgba(30, 41, 59, 0.2) !important;
            width: 42px !important;
            height: 42px !important;
            border-radius: 50% !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: none !important;
        }
        .shi-addresscolor ul.shi-btmsocal li a i {
            color: #1e293b !important;
            line-height: 1 !important;
        }
        .shi-addresscolor ul.shi-btmsocal li a:hover {
            background: #1e293b !important;
            border-color: #1e293b !important;
        }
        .shi-addresscolor ul.shi-btmsocal li a:hover i {
            color: #f9db54 !important;
        }
        .shi-btn,
        .shi-btn:hover,
        .shi-btn.btncol,
        .shi-btn.btncol:hover,
        .btn {
            box-shadow: none !important;
        }
        .shi-durationinner {
            background: #fef9c3;
            color: #1e293b !important;
            border: 1px solid #f9db54;
            display: inline-block;
            padding: 3px 12px;
            border-radius: 999px;
            font-size: 12px !important;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .shi-onpack {
            background: #f9db54 !important;
            padding: 64px 0 !important;
            height: auto !important;
        }
        .shi-onpack .shi-headtxt,
        .shi-toppacknew .shi-headtxt,
        .shi-destinationpkg .shi-headtxt,
        .shi-toppack .shi-headtxt,
        .shi-toppackother .shi-headtxt,
        .shi-bestservices .shi-headtxt,
        .shi-customersreview .shi-headtxt {
            color: #1e293b !important;
        }
        .shi-onpack .shi-subheadtxt,
        .shi-toppacknew .shi-subheadtxt,
        .shi-destinationpkg .shi-subheadtxt,
        .shi-toppack .shi-subheadtxt,
        .shi-toppackother .shi-subheadtxt,
        .shi-bestservices .shi-subheadtxt,
        .shi-customersreview .shi-subheadtxt {
            color: #334155 !important;
        }
        .shi-toppacknew {
            background: #f8fafc !important;
            background-image: none !important;
        }
        .shi-destinationpkg {
            background: #f9db54 !important;
        }
        .shi-destinationpkg .shi-destiblk {
            background: #ffffff !important;
        }
        .shi-toppack {
            background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.42) 0%, rgba(248, 250, 252, 0.36) 100%), url('https://images.unsplash.com/photo-1486870591958-9b9d0d1dda99?auto=format&fit=crop&w=1800&q=80') !important;
            background-size: cover !important;
            background-position: center center !important;
            height: auto !important;
            padding: 64px 0 !important;
        }
        .shi-toppackother {
            background: #f9db54 !important;
            height: auto !important;
            padding: 64px 0 !important;
        }
        .shi-destinationpkg .viewallblk .shi-btn.btncol,
        .shi-toppackother .viewallblk .shi-btn.btncol {
            background: #1e293b !important;
            color: #f9db54 !important;
        }
        .shi-destinationpkg .viewallblk .shi-btn.btncol:hover,
        .shi-toppackother .viewallblk .shi-btn.btncol:hover {
            background: #0f172a !important;
            color: #ffffff !important;
        }
        .shi-bestservices {
            background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.42) 0%, rgba(248, 250, 252, 0.36) 100%), url('https://images.unsplash.com/photo-1454496522488-7a8e488e8606?auto=format&fit=crop&w=1800&q=80') !important;
            background-size: cover !important;
            background-position: center center !important;
        }
        .tt-service-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            height: 100%;
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }
        .tt-service-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #f9db54;
            color: #1e293b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .tt-service-card h5 {
            color: #1e293b;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .tt-service-card p {
            color: #475569;
            font-size: 14px;
            line-height: 1.55;
            margin: 0;
        }
        .shi-customersreview {
            background: #f9db54 !important;
            background-image: none !important;
        }
        .shi-customersreview .bg-body-tertiary {
            background: transparent !important;
        }
        .shi-customersreview .card {
            background: #ffffff !important;
            border: 1px solid rgba(30, 41, 59, 0.1) !important;
            color: #1e293b !important;
        }
        .shi-customersreview .card-text {
            color: #334155 !important;
        }
        .shi-customersreview .card-title {
            color: #1e293b !important;
        }
        /* Simple Section-Wise Guides (Our Story, Why Travel With Us, Permit, Altitude) */
        .tt-simple-section {
            padding: 60px 0;
        }
        .tt-simple-section.bg-white-sec {
            background-color: #ffffff;
            background-size: cover;
            background-position: center center;
        }
        #our-story.bg-white-sec {
            background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.45) 0%, rgba(248, 250, 252, 0.38) 100%), url('https://images.unsplash.com/photo-1589308078059-be1415eab4c3?auto=format&fit=crop&w=1800&q=80');
        }
        #altitude-safety.bg-white-sec {
            background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.45) 0%, rgba(248, 250, 252, 0.38) 100%), url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1800&q=80');
        }
        .tt-simple-section.bg-light-sec {
            background-image: linear-gradient(135deg, rgba(248, 250, 252, 0.45) 0%, rgba(255, 255, 255, 0.38) 100%), url('https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=1800&q=80');
            background-size: cover;
            background-position: center center;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }
        .shi-white-bg {
            background: #ffffff !important;
            background-image: none !important;
            height: auto !important;
            padding: 52px 0 48px !important;
        }
        .tt-partner-swiper {
            width: 100%;
            overflow: hidden;
            margin-top: 28px;
        }
        .tt-partner-swiper .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 86px;
            padding: 8px 12px;
        }
        .tt-partner-swiper .swiper-slide img {
            max-height: 68px;
            max-width: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }
        .tt-simple-section .shi-headtxt,
        .tt-simple-section .shi-subheadtxt,
        .shi-toppacknew .shi-headtxt,
        .shi-toppacknew .shi-subheadtxt,
        .shi-toppack .shi-headtxt,
        .shi-toppack .shi-subheadtxt,
        .shi-bestservices .shi-headtxt,
        .shi-bestservices .shi-subheadtxt,
        .shi-white-bg .shi-main-hdg,
        .shi-white-bg .shi-txtpar {
            text-shadow: 0 1px 10px rgba(255, 255, 255, 0.95);
        }
        .tt-simple-section.bg-yellow-sec {
            background: #f9db54;
        }
        .tt-simple-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
        }
        .bg-white-sec .tt-simple-card {
            background: rgba(255, 255, 255, 0.96);
        }
        .tt-simple-card-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }
        .tt-simple-icon {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #f9db54;
            color: #1e293b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }
        .tt-simple-card h5 {
            color: #1e293b;
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }
        .tt-simple-card p,
        .tt-simple-card li {
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }
        .tt-elevation-pill {
            background: #fffbeb;
            border: 1px solid #f9db54;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13.5px;
            color: #1e293b;
            height: 100%;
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
            overflow: hidden !important;
            position: relative !important;
            padding: 4px 0 !important;
        }
        .popupsliderblk .swiper-container {
            width: 100% !important;
            overflow: hidden !important;
            padding: 4px 0 !important;
        }
        .popupsliderblk .swiper-slide {
            height: auto !important;
            transform: none !important;
            opacity: 1 !important;
        }
        .popupsliderblk .edublk {
            width: 100% !important;
            height: 260px !important;
            position: relative !important;
            border-radius: 12px !important;
            overflow: hidden !important;
            border: 1px solid #e2e8f0 !important;
            background: #1e293b;
        }
        .popupsliderblk .edublk a {
            display: block !important;
            width: 100% !important;
            height: 100% !important;
            position: relative !important;
        }
        .popupsliderblk .edublk img {
            width: 100% !important;
            height: 260px !important;
            object-fit: cover !important;
            display: block !important;
        }
        .popupsliderblk .edublk .overleynew {
            position: absolute !important;
            inset: 0 !important;
            width: 100% !important;
            height: 100% !important;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.05) 35%, rgba(15, 23, 42, 0.78) 100%) !important;
            display: flex !important;
            align-items: flex-end !important;
            justify-content: center !important;
            padding: 18px 14px !important;
            z-index: 2 !important;
        }
        .popupsliderblk .edublk .overleynew .thhead {
            position: static !important;
            transform: none !important;
            color: #ffffff !important;
            font-size: 15.5px !important;
            font-weight: 700 !important;
            line-height: 1.35 !important;
            text-align: center !important;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.45);
        }
        .popupsliderblk .swiper-button-next,
        .popupsliderblk .swiper-button-prev {
            width: 40px !important;
            height: 40px !important;
            margin-top: -20px !important;
            border-radius: 50% !important;
            background-color: #ffffff !important;
            background-image: none !important;
            border: 1px solid #cbd5e1 !important;
            color: #1e293b !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            z-index: 10 !important;
        }
        .popupsliderblk .swiper-button-next::after,
        .popupsliderblk .swiper-button-prev::after {
            content: '' !important;
            display: inline-block;
            width: 10px;
            height: 10px;
            border-top: 2.5px solid #1e293b;
            border-right: 2.5px solid #1e293b;
        }
        .popupsliderblk .swiper-button-next::after {
            transform: rotate(45deg);
            margin-left: -3px;
        }
        .popupsliderblk .swiper-button-prev::after {
            transform: rotate(-135deg);
            margin-right: -3px;
        }
        .popupsliderblk .swiper-button-next:hover,
        .popupsliderblk .swiper-button-prev:hover {
            background-color: #f9db54 !important;
            border-color: #eab308 !important;
        }
        .shi-customersreview .carousel-control-prev,
        .shi-customersreview .carousel-control-next {
            width: 40px !important;
            height: 40px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            background: #1e293b !important;
            border-radius: 50% !important;
            opacity: 0.9 !important;
        }
        .shi-customersreview .carousel-control-prev:hover,
        .shi-customersreview .carousel-control-next:hover {
            opacity: 1 !important;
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
        @media (max-width: 1199.98px) and (min-width: 992px) {
            .header-main-logo img {
                height: 92px;
            }
            .shi-top-b ul.spi-topleft li,
            .shi-top-b ul.spi-topright li {
                font-size: 13px;
            }
            .menubar .navbar-dark .navbar-nav .nav-link {
                font-size: 11.5px;
                padding-left: 5px;
                padding-right: 5px;
            }
        }
        @media (max-width: 991.98px) {
            .headerbgnew {
                height: auto !important;
            }
            .headeblk {
                position: relative !important;
                height: auto !important;
                padding: 8px 0;
            }
            .menubar .navbar-collapse {
                background: #ffffff;
                border: 1px solid rgba(30, 41, 59, 0.12);
                border-radius: 10px;
                padding: 10px 14px;
                margin-top: 10px;
            }
            .menubar .navbar-dark .navbar-nav .nav-link {
                padding: 8px 4px;
                border-bottom: 1px solid #f1f5f9;
            }
            .menubar .navbar-dark .navbar-nav .dropdown-menu {
                border: none;
                background: #f8fafc;
                padding-left: 10px;
            }
            .newslide,
            .newslide .swiper-container,
            .newslide .swiper-slide {
                height: 440px !important;
            }
            .offerslidernew {
                width: 92% !important;
                max-width: 92% !important;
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
            .shi-top-b .topmody {
                margin: 6px 0;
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
            .tt-simple-section {
                padding: 48px 0;
            }
        }
        @media (max-width: 575.98px) {
            .newslide,
            .newslide .swiper-container,
            .newslide .swiper-slide {
                height: 360px !important;
            }
            .offerslidernew {
                padding: 14px 12px !important;
            }
            .tt-enquiry-wrap {
                padding: 24px 16px !important;
            }
            .tt-why-photo-wrap img {
                height: 240px !important;
            }
            .tt-simple-section,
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
                padding: 40px 0 !important;
            }
            .tt-simple-card,
            .tt-service-card {
                padding: 16px;
            }
            .tt-service-icon {
                width: 42px;
                height: 42px;
                font-size: 18px;
            }
            .tt-contact-card a,
            .tt-contact-card p {
                word-break: break-word;
            }
            .popupsliderblk .swiper-button-next,
            .popupsliderblk .swiper-button-prev,
            .shi-customersreview .carousel-control-prev,
            .shi-customersreview .carousel-control-next {
                width: 34px !important;
                height: 34px !important;
            }
            .shi-btmstrip {
                padding: 40px 0 32px !important;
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
