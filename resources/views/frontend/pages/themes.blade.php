@extends('frontend.layouts.app')

@section('title', 'Trip Themes | Tibet Trekking Tour')

@section('content')
    <div class="bradcum">
        <div class="container">
            <div class="row">
                <ul id="breadcrumbs-one">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('themes.index') }}" class="current">Holidays By Ideas</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="backimg">
        <div class="overley">
            <div class="bgt">
                <h1>Holidays By Ideas</h1>
                <p>
                    We love to travel to new places and explore the bounty of the high plateau. New and refreshing holidays by ideas are always delightful in Tibet for its extreme richness in natural beauty and ancient culture. You will get everything in Tibet starting from snow-capped towering peaks to crystal blue alpine lakes, vast open grasslands to age-old monasteries, the holy pilgrimage lanes of Lhasa to the remote quiet villages across the plateau.
                </p>
                <p class="moretext">
                    Different places have different tastes, different feel, new customs, and new sensations. Everything new will excite your senses to delve deep into the region&rsquo;s richness and variety. If it seems overwhelming, worry not, for we will help you to explore amazing places in Tibet with grand holiday destination ideas &mdash; from Qinghai-Xizang Railway train journeys and G318 overland adventures to sacred Kailash pilgrimages, photography tours, cycling routes, and trekking trails.
                </p>
                <a class="moreless-button" href="#">Read more</a>
            </div>
        </div>
    </div>

    <div class="shi-maincontent">
        <div class="container">
            <div class="main">
                <h2>List of Holidays By Ideas</h2>

                @foreach($themes as $theme)
                    <div class="view view-fifth">
                        <img src="{{ asset($theme['image']) }}" alt="{{ $theme['title'] }}" title="{{ $theme['title'] }}" />
                        <div class="shi-hname" style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px;">
                            <a href="{{ route('themes.show', $theme['slug']) }}">{{ $theme['title'] }}</a>
                            <span class="badge" style="background: #FAD216; color: #1e293b; font-weight: 700; font-size: 11px;">{{ $theme['tour_count'] ?? 0 }} Tours</span>
                        </div>
                        <div class="mask">
                            <h2 title="{{ $theme['title'] }}">
                                <a href="{{ route('themes.show', $theme['slug']) }}">{{ $theme['title'] }}</a>
                            </h2>
                            <p>{!! strip_tags((string) $theme['description'], '<strong><em><b><i><u><br><span>') !!}</p>
                            <a href="{{ route('themes.show', $theme['slug']) }}" class="info">
                                View All Tours ({{ $theme['tour_count'] ?? 0 }})
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $('.moreless-button').on('click', function(e) {
            e.preventDefault();
            $('.moretext').slideToggle();
            $(this).text($(this).text() === 'Read more' ? 'Read less' : 'Read more');
        });
    </script>
@endpush
