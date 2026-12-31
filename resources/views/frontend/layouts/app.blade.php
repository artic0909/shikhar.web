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
        .goog-te-banner-frame.skiptranslate,
        iframe.goog-te-banner-frame {
            display: none !important;
        }
        .tt-lang-wrap {
            position: relative;
        }
        .tt-gt-hidden {
            position: absolute;
            left: -9999px;
            top: -9999px;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }
        .tt-lang-btn {
            background: #ecebf0 !important;
            color: #3e3065 !important;
            font-size: 12.5px !important;
            font-weight: 700 !important;
            padding: 5px 10px !important;
            border-radius: 4px;
            display: inline-flex !important;
            align-items: center;
            gap: 6px;
            text-decoration: none !important;
        }
        .tt-g-badge {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: conic-gradient(#4285f4 0 90deg, #34a853 90deg 180deg, #fbbc05 180deg 270deg, #ea4335 270deg 360deg);
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }
        .tt-lang-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            z-index: 1050;
            min-width: 180px;
            padding: 6px 0;
            background: #ffffff;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
        }
        .tt-lang-wrap:hover .tt-lang-menu,
        .tt-lang-menu.show {
            display: block;
        }
        .tt-lang-menu .dropdown-item {
            font-size: 13.5px;
            padding: 6px 14px;
            color: #1e3a8a;
        }
        .tt-lang-menu .dropdown-item.active,
        .tt-lang-menu .dropdown-item:hover {
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 700;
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
            .tt-mega-dropdown {
                min-width: 560px;
                padding: 16px 22px;
                border-radius: 6px;
                border: 1px solid #e2e8f0;
                box-shadow: 0 14px 32px rgba(15, 23, 42, 0.14);
            }
            .tt-mega-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(230px, 1fr));
                column-gap: 28px;
            }
            .tt-mega-grid .dropdown-item {
                padding: 10px 4px;
                border-bottom: 1px solid #e2e8f0;
                white-space: normal;
                font-size: 13.5px;
                color: #1e293b;
                background: transparent;
            }
            .tt-mega-grid .dropdown-item:hover {
                background: #fffbeb;
                color: #1e293b;
            }
        }
        .shi-btmstrip img.footer-logo {
            max-height: 120px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
            margin-bottom: 12px;
        }
        /* #FAD216 Theme Color Overrides (Header & Footer kept, shikhar.com UI preserved) */
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            height: auto !important;
            top: 0 !important;
            overflow-x: hidden !important;
            max-width: 100% !important;
        }
        body > .skiptranslate {
            display: none !important;
        }
        .headeblk {
            background: #FAD216 !important;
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
            font-weight: 400 !important;
        }
        .menubar .navbar-dark .navbar-nav .nav-link:hover {
            color: #7c1d26 !important;
        }
        .menubar .navbar-dark .navbar-toggler {
            border-color: rgba(30, 41, 59, 0.25);
        }
        .menubar .navbar-dark .navbar-toggler-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba(30, 41, 59, 0.9)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
        }
        /* Footer (#FAD216 + footerbg2 skyline) */
        .shi-bacbg {
            margin-top: 0 !important;
            background: #ffffff !important;
            background-image: none !important;
            height: auto !important;
            overflow: hidden !important;
            line-height: 0 !important;
            padding: 0 !important;
        }
        .tt-footer-skyline {
            width: 100%;
            height: 160px;
            object-fit: cover;
            object-position: center 63%;
            display: block;
            margin-bottom: -2px;
        }
        @media (max-width: 767.98px) {
            .tt-footer-skyline {
                height: 95px;
            }
        }
        .shi-btmstrip {
            background: #FAD216 !important;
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
            color: #FAD216;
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
            background: #FAD216 !important;
            color: #1e293b !important;
            padding: 18px 0 !important;
            margin: 0 !important;
            border-top: 1px solid rgba(30, 41, 59, 0.15);
            font-size: 13.5px;
            font-weight: 500;
        }
        /* #FAD216 Theme Accents on shikhar.com UI Sections (native style.css layout & responsive preserved) */
        .shi-onpack {
            background: #FAD216 !important;
            padding: 50px 0 !important;
        }
        .shi-onpack .viewallblk {
            clear: both;
            margin-top: 0 !important;
            padding-top: 105px !important;
            position: relative;
            z-index: 2;
        }
        .shi-onpack .viewallblk .shi-btn.btncol {
            background-color: #49452c !important;
            color: #FAD216 !important;
        }
        .shi-onpack .viewallblk .shi-btn.btncol:hover {
            background-color: #1e293b !important;
            color: #ffffff !important;
        }
        .shi-btn.btncol {
            background-color: #FAD216 !important;
            color: #1e293b !important;
        }
        .shi-btn.btncol:hover {
            background-color: #49452c !important;
            color: #FAD216 !important;
        }
        .shi-btn {
            color: #FAD216 !important;
        }
        .shi-btn:hover {
            background-color: #FAD216 !important;
            color: #49452c !important;
        }
        .shi-searchbg .shi-btn {
            background: #FAD216 !important;
            color: #1e293b !important;
            font-weight: 700;
        }
        .colyellow {
            color: #FAD216 !important;
        }
        .shi-addresscolor .shi-addressicon .fa-map-marker {
            color: #FAD216 !important;
        }
        .shi-addresscolor .setblk .rhead {
            background: #FAD216 !important;
            color: #1e293b !important;
        }
        .shi-addresscolor .shi-btmsocal li {
            border-color: #FAD216 !important;
        }
        .shi-addresscolor .shi-btmsocal li .fa {
            color: #FAD216 !important;
        }
        .shi-tourpackages .shi-btn {
            background: #FAD216 !important;
            color: #1e293b !important;
            font-weight: 700;
        }
        .shi-addressform .shi-btn {
            background: #FAD216 !important;
            color: #1e293b !important;
            font-weight: 700;
        }
        .headerbgnew.headerbgnew-inner {
            height: auto !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            background: none !important;
            background-image: none !important;
        }
        .headerbgnew.headerbgnew-inner .headeblk {
            position: relative !important;
        }
        .bradcum {
            margin-top: 0 !important;
        }
        .shi-white-bg {
            background: #ffffff !important;
            height: auto !important;
            padding: 52px 0 48px !important;
        }
        /* Inner Page (About / Guides) #FAD216 Accents */
        .staicblk {
            padding: 36px 0 48px;
        }
        .staicblk .frmblkleft h1 {
            color: #1e293b;
            border-bottom: 3px solid #FAD216;
            padding-bottom: 8px;
            margin-bottom: 18px;
        }
        .staicblk .frmblkleft p {
            line-height: 1.7;
            color: #334155;
            margin-bottom: 14px;
        }
        .staicblk .frmblkleft ul {
            padding-left: 0;
            margin-bottom: 18px;
            list-style: none;
        }
        .staicblk .frmblkleft ul li {
            color: #334155;
            line-height: 1.65;
            margin-bottom: 6px;
        }
        .shileft-head {
            background: #FAD216 !important;
            color: #1e293b !important;
            font-weight: 700;
        }
        ul.shi-destilist li i {
            color: #d97706;
            margin-right: 6px;
        }
        /* Trip Themes (.view-fifth) & Destinations (.view-tenth) #FAD216 Accents */
        .bgt {
            max-width: 1160px !important;
            width: 100% !important;
            padding-left: 15px !important;
            padding-right: 15px !important;
        }
        .view.view-fifth img,
        .view.view-tenth img {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }
        .shi-hname {
            background: rgba(30, 41, 59, 0.85);
        }
        .shi-hname a {
            color: #FAD216 !important;
        }
        .view a.info,
        .moreless-button {
            background: #FAD216 !important;
            color: #1e293b !important;
            font-weight: 700;
        }
        .moreless-button {
            display: inline-block;
            margin-bottom: 24px !important;
        }
        .staicblk .frmblkleft h2 {
            color: #1e293b;
            font-size: 22px;
            margin-top: 24px;
            margin-bottom: 12px;
        }
        /* Tour Packages (.shi-showblk) & Pagination #FAD216 Accents + Responsive */
        .shi-showblk .imgblk img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }
        .shi-showblk .contentblk {
            width: calc(100% - 250px);
        }
        .shi-showblk .dayshow {
            background: #FAD216 !important;
            color: #1e293b !important;
            border-top: 2px solid #49452c;
        }
        .shi-showblk .prics {
            background: #49452c !important;
            color: #FAD216 !important;
        }
        .shi-showblk .divlin1,
        .shi-showblk .divlin2 {
            background: #FAD216 !important;
        }
        .shi-showblk .btnall li {
            background: #FAD216 !important;
        }
        .shi-showblk .btnall li a {
            background: transparent !important;
            color: #1e293b !important;
            font-weight: 700;
        }
        .shi-showblk .btnall li:nth-child(2n) {
            background: #49452c !important;
        }
        .shi-showblk .btnall li:nth-child(2n) a {
            color: #FAD216 !important;
        }
        .shi-showblk .btnall li:hover {
            background: #1e293b !important;
        }
        .shi-showblk .btnall li:hover a {
            color: #FAD216 !important;
        }
        ul.pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin: 16px 0;
            padding: 0;
            list-style: none;
        }
        ul.pagination li a {
            display: inline-block;
            padding: 6px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            color: #1e293b;
            background: #ffffff;
            text-decoration: none;
            font-weight: 600;
        }
        ul.pagination li a.current,
        ul.pagination li a:hover {
            background: #FAD216 !important;
            border-color: #FAD216 !important;
            color: #1e293b !important;
        }
        @media (max-width: 991.98px) {
            .frmblkleft,
            .frmblkright {
                width: 100% !important;
                float: none !important;
                margin-right: 0 !important;
                margin-bottom: 24px;
            }
            .shi-mainblk {
                display: flex;
                flex-direction: column-reverse;
                gap: 24px;
            }
            .shi-bleft,
            .shi-bright {
                width: 100% !important;
                float: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .shi-showblk {
                display: flex;
                flex-direction: column;
                height: auto !important;
            }
            .shi-showblk .imgblk,
            .shi-showblk .contentblk {
                width: 100% !important;
                float: none !important;
                height: auto !important;
                padding-left: 0 !important;
                margin-top: 12px;
            }
            .shi-showblk .imgblk {
                margin-top: 0;
            }
            .shi-showblk .btnall {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }
            .shi-showblk .btnall li {
                width: auto !important;
                margin: 0 !important;
            }
        }
        /* Modern Showcase Pages (Private Tours, Group Tours, Testimonials) */
        .tt-modern-hero {
            background: linear-gradient(135deg, #f8fafc 0%, #fffbeb 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 48px 0 36px;
        }
        .tt-modern-pill {
            display: inline-block;
            background: #FAD216;
            color: #1e293b;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        .tt-modern-hero h1 {
            color: #0f172a;
            font-weight: 800;
            font-size: clamp(1.75rem, 3.2vw, 2.5rem);
            margin-bottom: 10px;
        }
        .tt-modern-hero p {
            color: #475569;
            font-size: 15.5px;
            max-width: 760px;
            line-height: 1.65;
            margin-bottom: 22px;
        }
        .tt-modern-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .tt-modern-tab {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #1e293b;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            transition: all 0.2s ease;
        }
        .tt-modern-tab:hover {
            border-color: #FAD216;
            background: #fffbeb;
            color: #0f172a;
        }
        .tt-modern-tab.active {
            background: #FAD216;
            border-color: #FAD216;
            color: #0f172a;
            font-weight: 700;
        }
        .tt-modern-section {
            background: #f8fafc;
            padding: 48px 0 64px;
        }
        .tt-modern-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .tt-modern-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, 0.1);
        }
        .tt-card-duration {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: #FAD216;
            color: #1e293b;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
        }
        .tt-card-code {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(15, 23, 42, 0.85);
            color: #FAD216;
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
        }
        .tt-stars i {
            color: #eab308;
            font-size: 14px;
        }
        .tt-badge-soft {
            background: #fef9c3;
            color: #854d0e;
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }
        .tt-quote {
            color: #334155;
            font-size: 14.5px;
            line-height: 1.7;
            margin-bottom: 0;
        }
        .tt-author-row {
            display: flex;
            align-items: center;
            gap: 12px;
            border-top: 1px solid #f1f5f9;
        }
        .tt-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #FAD216;
            color: #1e293b;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .tt-video-thumb {
            position: relative;
            height: 155px;
            overflow: hidden;
        }
        .tt-video-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .tt-video-badge {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(15, 23, 42, 0.85);
            color: #ffffff;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 5px;
        }
        .tt-play-btn {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #FAD216;
            color: #1e293b !important;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            padding-left: 3px;
            text-decoration: none !important;
        }
        .tt-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .tt-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .tt-tripadvisor-summary {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 5px solid #FAD216;
            border-radius: 14px;
            padding: 24px 28px;
        }
        .tt-ta-bubbles {
            display: flex;
            gap: 4px;
        }
        .tt-ta-bubbles span {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #00aa6c;
            display: inline-block;
        }
        /* Dual-Row Opposite Direction Marquee Showcase */
        .tt-marquee-wrap {
            overflow: hidden;
            position: relative;
            width: 100%;
            padding: 10px 0;
        }
        .tt-marquee-track {
            display: flex;
            gap: 22px;
            width: max-content;
            will-change: transform;
        }
        .tt-marquee-ltr {
            animation: tt-scroll-ltr 18s linear infinite;
        }
        .tt-marquee-rtl {
            animation: tt-scroll-rtl 18s linear infinite;
        }
        .tt-marquee-wrap:hover .tt-marquee-track {
            animation-play-state: paused;
        }
        .tt-marquee-item {
            width: 300px;
            flex: 0 0 300px;
        }
        .tt-marquee-item-wide {
            width: 330px;
            flex: 0 0 330px;
        }
        @keyframes tt-scroll-rtl {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        @keyframes tt-scroll-ltr {
            0% { transform: translateX(-50%); }
            100% { transform: translateX(0); }
        }
        @media (max-width: 575.98px) {
            .tt-marquee-item,
            .tt-marquee-item-wide {
                width: 265px;
                flex: 0 0 265px;
            }
        }
        .tourinner img,
        .shi-destiblk .imgblk img,
        .edublk img {
            width: 100% !important;
            height: 225px !important;
            object-fit: cover !important;
            display: block;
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
            .shi-top-b {
                padding: 2px 0 6px;
                margin-bottom: 4px;
            }
            .shi-top-b .tt-topbar-row {
                flex-wrap: nowrap;
                gap: 8px;
            }
            .shi-top-b ul.spi-topleft,
            .shi-top-b ul.spi-topright {
                justify-content: flex-start;
                flex-wrap: nowrap;
                gap: 6px;
                margin: 0;
                padding: 0;
            }
            .shi-top-b ul.spi-topleft li a {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                border-radius: 6px;
                background: rgba(255, 255, 255, 0.45);
            }
            .shi-top-b #searchInput.form-control {
                height: 32px;
                padding: 4px 10px;
                font-size: 12.5px;
            }
            .shi-top-b .tt-lang-btn {
                padding: 4px 8px;
                font-size: 12px;
                height: 32px;
            }
            .shi-toppacknew .row {
                margin-left: 0;
                margin-right: 0;
            }
            .popupsliderblk,
            .popupsliderblk .swiper-container,
            .popupsliderblk .edublk {
                width: 100% !important;
                max-width: 100% !important;
                margin-left: auto !important;
                margin-right: auto !important;
            }
        }
        @media (min-width: 992px) {
            .menubar .nav-item.dropdown:hover > .dropdown-menu {
                display: block;
                margin-top: 0;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="headerbgnew @unless(View::hasSection('hero')) headerbgnew-inner @endunless">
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

        $('.menubar .nav-link.dropdown-toggle').on('click', function(e) {
            var href = $(this).attr('href');
            if (window.innerWidth >= 992 && href && href !== '#') {
                e.preventDefault();
                e.stopPropagation();
                window.location.href = href;
            }
        });

        if (document.querySelector('.tt-partner-swiper')) {
            new Swiper('.tt-partner-swiper', {
                slidesPerView: 2,
                spaceBetween: 20,
                loop: true,
                speed: 900,
                preventClicks: false,
                preventClicksPropagation: false,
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
        }
    </script>

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: "en,de,ja,es,it,sk,cs,fr",
                autoDisplay: false
            }, 'google_translate_element');
        }

        (function() {
            function setGoogTransCookie(lang) {
                var host = window.location.hostname;
                var parts = host.split('.');
                var domains = ['', host, '.' + host];
                if (parts.length > 2) {
                    domains.push('.' + parts.slice(-2).join('.'));
                }

                if (lang === 'en') {
                    domains.forEach(function(d) {
                        var domAttr = d ? '; domain=' + d : '';
                        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/' + domAttr + ';';
                        document.cookie = 'googtrans=/en/en; path=/' + domAttr + ';';
                    });
                } else {
                    var val = '/en/' + lang;
                    domains.forEach(function(d) {
                        var domAttr = d ? '; domain=' + d : '';
                        document.cookie = 'googtrans=' + val + '; path=/' + domAttr + ';';
                    });
                }
            }

            function getActiveLang() {
                var match = document.cookie.match(/(?:^|;\s*)googtrans=\/en\/([a-zA-Z-]+)/);
                return match ? match[1] : 'en';
            }

            function updateLangUI(lang) {
                var labelEl = document.getElementById('ttCurrentLangLabel');
                document.querySelectorAll('.tt-lang-option').forEach(function(opt) {
                    var isActive = opt.getAttribute('data-lang') === lang;
                    opt.classList.toggle('active', isActive);
                    if (isActive && labelEl) {
                        labelEl.textContent = opt.getAttribute('data-label') || 'Select Language';
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function() {
                updateLangUI(getActiveLang());

                var toggleBtn = document.getElementById('ttLangToggle');
                var langMenu = document.getElementById('ttLangMenu');

                if (toggleBtn && langMenu) {
                    toggleBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        langMenu.classList.toggle('show');
                    });

                    document.addEventListener('click', function(e) {
                        if (!e.target.closest('.tt-lang-wrap')) {
                            langMenu.classList.remove('show');
                        }
                    });
                }

                document.querySelectorAll('.tt-lang-option').forEach(function(opt) {
                    opt.addEventListener('click', function(e) {
                        e.preventDefault();
                        var lang = this.getAttribute('data-lang');
                        setGoogTransCookie(lang);
                        updateLangUI(lang);
                        if (langMenu) {
                            langMenu.classList.remove('show');
                        }

                        if (lang === 'en') {
                            var bannerFrame = document.querySelector('iframe.goog-te-banner-frame');
                            if (bannerFrame && bannerFrame.contentDocument) {
                                var restoreBtn = bannerFrame.contentDocument.getElementById(':1.restore');
                                if (restoreBtn) {
                                    restoreBtn.click();
                                }
                            }
                            var comboEn = document.querySelector('.goog-te-combo');
                            if (comboEn) {
                                comboEn.value = 'en';
                                comboEn.dispatchEvent(new Event('change'));
                            }
                            setTimeout(function() {
                                window.location.reload();
                            }, 120);
                            return;
                        }

                        var combo = document.querySelector('.goog-te-combo');
                        if (combo) {
                            combo.value = lang;
                            combo.dispatchEvent(new Event('change'));
                        } else {
                            window.location.reload();
                        }
                    });
                });
            });
        })();
    </script>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    @stack('scripts')
</body>
</html>
