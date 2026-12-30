@extends('frontend.layouts.app')

@section('title', 'Brochures & Travel Guides | Tibet Trekking Tour')

@section('content')
    <div class="bradcum">
        <div class="container">
            <div class="row">
                <ul id="breadcrumbs-one">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('brochures.index') }}" class="current">Brochures &amp; Guides</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="staicblk">
        <div class="container">
            <div class="frmblkleft">
                <h1>Tibet Travel Guides &amp; Brochures</h1>
                <p>Explore our essential preparation guides and full day-by-day Tibet Trekking Tour dossiers prepared by our local Lhasa team.</p>

                <h2>Essential Preparation Guides</h2>
                <ul>
                    <li><a href="{{ route('about.our-story') }}"><strong>Our Story</strong></a> &mdash; Locally owned Lhasa operator &amp; certified native Tibetan guides.</li>
                    <li><a href="{{ route('about.why-travel-with-us') }}"><strong>Why Travel With Us</strong></a> &mdash; Direct service, transparent pricing, and 24-hour local support.</li>
                    <li><a href="{{ route('about.tibet-permit-guide') }}"><strong>Tibet Travel Permit Guide</strong></a> &mdash; Required documents, 15&ndash;20 working day timeline, and border permits.</li>
                    <li><a href="{{ route('about.altitude-safety') }}"><strong>Altitude &amp; Safety Guide</strong></a> &mdash; Destination elevations, acclimatisation rules, and medical protocols.</li>
                </ul>

                <h2>Tibet Trekking Tour Dossiers (T-001 to T-009)</h2>
                <ul>
                    @foreach($tours as $tour)
                        <li>
                            <a href="{{ route('tours.show', $tour['slug']) }}"><strong>{{ $tour['code'] }} &mdash; {{ $tour['title'] }}</strong></a>
                            ({{ $tour['duration'] }} &bull; {{ $tour['route'] }})
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="frmblkright">
                <div class="shi-backleft">
                    <div class="shileft-head">Ask Our Experts</div>
                    <ul class="shi-destilist">
                        <li><i class="fa fa-phone-square fa-lg"></i> <a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['contact_phone'] ?? '+97715550198') }}">{{ $siteSettings['contact_phone'] ?? '+977 1 555 0198' }}</a></li>
                        <li><i class="fa fa-whatsapp fa-lg"></i> <a href="{{ $whatsappHref ?? route('contact') }}" @if(isset($whatsappHref) && str_starts_with($whatsappHref, 'http')) target="_blank" rel="noopener" @endif>WhatsApp Helpdesk</a></li>
                        <li><i class="fa fa-envelope fa-lg"></i> <a href="mailto:{{ $siteSettings['contact_email'] ?? 'info@tibettrekkingtour.com' }}">{{ $siteSettings['contact_email'] ?? 'info@tibettrekkingtour.com' }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

@endsection
