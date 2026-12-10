@extends('frontend.layouts.app')

@section('title', 'Trip Themes | Tibet Trekking Tour')

@section('content')
    <div class="bradcum">
        <div class="container">
            <div class="row">
                <ul id="breadcrumbs-one">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('themes.index') }}" class="current">Trip Themes</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="backimg">
        <div class="overley">
            <div class="bgt">
                <h1>Tibet Trip Themes</h1>
                <p>
                    Tibet offers trekking and hiking for every level, from gentle monastery and lakeside walks to classic valley pass treks and multi-day sacred mountain circuits. Trails cross grasslands, river valleys, alpine meadows and prayer-flag ridges, with views of holy lakes, sacred peaks, monasteries and nomad camps.
                </p>
                <p class="moretext">
                    Most routes are walking trails rather than technical mountaineering; the main challenges come from altitude and weather. A slow pace, enough rest and local support are essential. Our local guides know the trails and acclimatization needs of the plateau, and arrange the required permits, private vehicle, accommodation and any porter or horse-yak help needed along the route.<br><br>
                    The best hiking season runs from May to October; high trails and passes may be snowy or closed outside this window. Each tour is matched to your fitness level and available time, to show the original, quiet and peaceful beauty of Tibet through local eyes.
                </p>
                <a class="moreless-button" href="#">Read more</a>
            </div>
        </div>
    </div>

    <div class="shi-maincontent">
        <div class="container">
            <div class="main">
                <h2>List of Tibet Trip Themes</h2>

                @foreach($themes as $theme)
                    <div class="view view-fifth">
                        <img src="{{ $theme['image'] }}" alt="{{ $theme['title'] }}" title="{{ $theme['title'] }}" />
                        <div class="shi-hname">
                            <a href="{{ route('tours.index', ['theme' => $theme['slug']]) }}">{{ $theme['title'] }}</a>
                        </div>
                        <div class="mask">
                            <h2 title="{{ $theme['title'] }}">
                                <a href="{{ route('tours.index', ['theme' => $theme['slug']]) }}">{{ $theme['title'] }}</a>
                            </h2>
                            <p>{{ $theme['description'] }}</p>
                            <a href="{{ route('tours.index', ['theme' => $theme['slug']]) }}" class="info">
                                View All Tours ({{ count($theme['tour_codes']) }})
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
