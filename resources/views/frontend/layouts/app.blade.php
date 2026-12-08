<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>@yield('title', 'India Tour Packages | Best Travel Agency in India | Holiday packages')</title>
    <meta name="description" content="@yield('meta_description', 'India Tour Packages -Shikhar Travel is an Award-winning tour & Best Travel Agency in India offering deals on India Holiday packages. Trip to India with our well-crafted vacation tour packages.')">
    <meta name="keywords" content="@yield('meta_keywords', 'holiday package India, tour and travel agency, Indian travel agent, travel agency in India, tour operators, adventure tour operators in India, holiday packages in India, India tour packages, Indian travel agency, educational tours, adventure tours, travel agency in india, India holiday packages, tour of india, travel to india, indian holiday')">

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
            max-height: 150px;
            width: auto;
            object-fit: contain;
            margin-bottom: 12px;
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
                        <img src="{{ asset('logo.png') }}" alt="Shikhar logo" />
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
            $("#searchInput").autocomplete({
                source: "https://www.shikhar.com/ajax-db-search.php",
                minLength: 1,
                select: function(event, ui) {
                    $("#searchInput").val(ui.item.value);
                    $("#userID").val(ui.item.id);
                }
            }).data("ui-autocomplete")._renderItem = function(ul, item) {
                return $("<li class='ui-autocomplete-row'></li>")
                    .data("item.autocomplete", item)
                    .append(item.label)
                    .appendTo(ul);
            };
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
