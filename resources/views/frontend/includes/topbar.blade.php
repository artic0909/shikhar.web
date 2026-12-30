<div class="shi-top-b">
    <div class="row">
        <div class="col-12 col-md-4">
            <ul class="spi-topleft">
                <li>
                    <a href="{{ $whatsappHref ?? route('contact') }}" @if(isset($whatsappHref) && str_starts_with($whatsappHref, 'http')) target="_blank" rel="noopener" @endif>
                        <i class="fa fa-whatsapp fa-lg" aria-hidden="true"></i> Tibet Helpdesk
                    </a>
                </li>
                <!-- <li><a href="{{ route('about') }}">Travel Guide</a></li> -->
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
        </div>
        <div class="col-12 col-md-3 topmody">
            <div class="autocomplete-container">
                <input id="searchInput" placeholder="Search Tibet Tours ..." autocomplete="off" value="" class="form-control">
            </div>
        </div>
        <div class="col-12 col-md-5">
            <ul class="spi-topright">
                <li class="pay-dropdown">
                    <a href="javascript:void(0);" class="pay-toggle">
                        <i class="fa fa-file-text-o"></i> Permits
                        <i class="fa fa-angle-down"></i>
                    </a>
                    <ul class="pay-submenu">
                        <li><a href="{{ route('about.tibet-permit-guide') }}">Tibet Travel Permit</a></li>
                        <li><a href="{{ route('about.altitude-safety') }}">Altitude &amp; Safety</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('contact') }}"><i class="fa fa-compass" aria-hidden="true"></i> Plan Trip</a></li>
                <li class="dropdown tt-lang-wrap notranslate">
                    <a href="javascript:void(0);" class="tt-lang-btn" id="ttLangToggle" aria-haspopup="true" aria-expanded="false">
                        <span class="tt-g-badge">G</span>
                        <span id="ttCurrentLangLabel">Select Language</span>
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
