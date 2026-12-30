<div class="shi-top-b">
    <div class="row align-items-center no-gutters tt-topbar-row">
        <div class="col-auto col-lg-4 pr-lg-2">
            <ul class="spi-topleft">
                <li>
                    <a href="{{ $whatsappHref ?? route('contact') }}" @if(isset($whatsappHref) && str_starts_with($whatsappHref, 'http')) target="_blank" rel="noopener" @endif title="Tibet Helpdesk">
                        <i class="fa fa-whatsapp fa-lg" aria-hidden="true"></i> <span class="d-none d-lg-inline">Tibet Helpdesk</span>
                    </a>
                </li>
                <!-- <li><a href="{{ route('about') }}">Travel Guide</a></li> -->
                <li class="d-none d-lg-inline-block"><a href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
        </div>
        <div class="col col-lg-3 px-lg-2 topmody">
            <div class="autocomplete-container">
                <input id="searchInput" placeholder="Search Tibet Tours ..." autocomplete="off" value="" class="form-control">
            </div>
        </div>
        <div class="col-auto col-lg-5 pl-lg-2">
            <ul class="spi-topright">
                <li class="pay-dropdown d-none d-lg-inline-block">
                    <a href="javascript:void(0);" class="pay-toggle">
                        <i class="fa fa-file-text-o"></i> Permits
                        <i class="fa fa-angle-down"></i>
                    </a>
                    <ul class="pay-submenu">
                        <li><a href="{{ route('about.tibet-permit-guide') }}">Tibet Travel Permit</a></li>
                        <li><a href="{{ route('about.altitude-safety') }}">Altitude &amp; Safety</a></li>
                    </ul>
                </li>
                <li class="d-none d-lg-inline-block"><a href="{{ route('contact') }}"><i class="fa fa-compass" aria-hidden="true"></i> Plan Trip</a></li>
                <li class="dropdown tt-lang-wrap notranslate">
                    <a href="javascript:void(0);" class="tt-lang-btn" id="ttLangToggle" aria-haspopup="true" aria-expanded="false">
                        <span class="tt-g-badge">G</span>
                        <span id="ttCurrentLangLabel" class="d-none d-sm-inline">Select Language</span>
                        <span class="d-inline d-sm-none">Lang</span>
                        <i class="fa fa-angle-down ml-1"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right tt-lang-menu" id="ttLangMenu" aria-labelledby="ttLangToggle">
                        <a class="dropdown-item tt-lang-option" href="javascript:void(0);" data-lang="en" data-label="Select Language">&rsaquo; English (Default)</a>
                        <a class="dropdown-item tt-lang-option" href="javascript:void(0);" data-lang="cs" data-label="Czech">&rsaquo; Czech</a>
                        <a class="dropdown-item tt-lang-option" href="javascript:void(0);" data-lang="fr" data-label="French">&rsaquo; French</a>
                        <a class="dropdown-item tt-lang-option" href="javascript:void(0);" data-lang="de" data-label="German">&rsaquo; German</a>
                        <a class="dropdown-item tt-lang-option" href="javascript:void(0);" data-lang="it" data-label="Italian">&rsaquo; Italian</a>
                        <a class="dropdown-item tt-lang-option" href="javascript:void(0);" data-lang="ja" data-label="Japanese">&rsaquo; Japanese</a>
                        <a class="dropdown-item tt-lang-option" href="javascript:void(0);" data-lang="sk" data-label="Slovak">&rsaquo; Slovak</a>
                        <a class="dropdown-item tt-lang-option" href="javascript:void(0);" data-lang="es" data-label="Spanish">&rsaquo; Spanish</a>
                    </div>
                    <div id="google_translate_element" class="tt-gt-hidden"></div>
                </li>
            </ul>
        </div>
    </div>
</div>
