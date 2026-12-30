@extends('frontend.layouts.app')

@section('title', 'Destinations | Tibet Trekking Tour')

@section('content')
    <div class="bradcum">
        <div class="container">
            <div class="row">
                <ul id="breadcrumbs-one">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('destinations.index') }}" class="current">Destinations</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="backimg">
        <div class="overley">
            <div class="bgt">
                <h1>Tibet Destinations</h1>
                <p>
                    We are a locally owned and operated Tibet travel company rooted in Lhasa, founded and managed by native Tibetan guides with years of professional experience serving international travellers. Our team holds official tour guiding certificates and has travelled across every corner of Tibet: Lhasa, Lhoka, Shigatse, Nyingchi and the remote highlands of Ngari.
                </p>
                <p class="moretext">
                    From gentle acclimatization walks around Potala Palace and Jokhang Temple to turquoise holy lakes at Yamdrok and Namtso, lush forest valleys in Nyingchi, Everest North Base Camp viewpoints, and the sacred Mount Kailash kora in Ngari, every destination is paced with gradual altitude gain and full permit support.
                </p>
                <a class="moreless-button" href="#">Read more</a>
            </div>
        </div>
    </div>

    <div class="shi-maincontent">
        <div class="container">
            <div class="main">
                <h2>List of Tour Packages by Destinations</h2>

                @foreach($destinations as $destination)
                    <div class="view view-tenth">
                        <img src="{{ str_starts_with($destination['image'], 'http') ? $destination['image'] : asset($destination['image']) }}" alt="{{ $destination['title'] }}" title="{{ $destination['title'] }}" />
                        <div class="shi-hname">
                            <a href="{{ route('tours.index', ['destination' => $destination['slug']]) }}">{{ $destination['title'] }}</a>
                        </div>
                        <div class="mask">
                            <h2 title="{{ $destination['title'] }}">
                                <a href="{{ route('tours.index', ['destination' => $destination['slug']]) }}">{{ $destination['title'] }}</a>
                            </h2>
                            <p>{!! strip_tags((string) $destination['description'], '<strong><em><b><i><u><br><span>') !!}</p>
                            <a href="{{ route('tours.index', ['destination' => $destination['slug']]) }}" class="info">
                                View All Tours ({{ count($destination['tour_codes']) }})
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
