@extends('frontend.layouts.app')

@section('title', $tour['title'] . ' | Tibet Trekking Tour')

@section('content')
    <div class="bradcum">
        <div class="container">
            <div class="row">
                <ul id="breadcrumbs-one">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('tours.index') }}">Tibet Tours</a></li>
                    <li><a href="#" class="current">{{ $tour['short_title'] }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="staicblk">
        <div class="container">
            <div class="frmblkleft">
                <h1>{{ $tour['title'] }}</h1>
                <p><em>{{ $tour['tagline'] }}</em></p>

                <div class="mb-4">
                    <img src="{{ str_starts_with($tour['image'], 'http') ? $tour['image'] : asset($tour['image']) }}" alt="{{ $tour['title'] }}" style="width: 100%; max-height: 360px; object-fit: cover; border-radius: 6px;" />
                </div>

                <h2>Tour Overview</h2>
                <p>{{ $tour['overview'] }}</p>

                <h2>Quick Facts</h2>
                <table class="table table-bordered table-striped mb-4">
                    <tbody>
                        <tr>
                            <th style="width: 32%;">Tour code</th>
                            <td>{{ $tour['code'] }}</td>
                        </tr>
                        <tr>
                            <th>Tour duration</th>
                            <td>{{ $tour['duration'] }}</td>
                        </tr>
                        <tr>
                            <th>Route</th>
                            <td>{{ $tour['route'] }}</td>
                        </tr>
                        <tr>
                            <th>Theme</th>
                            <td>{{ $tour['theme'] }}</td>
                        </tr>
                        <tr>
                            <th>Best for</th>
                            <td>{{ $tour['best_for'] }}</td>
                        </tr>
                        <tr>
                            <th>Highlights</th>
                            <td>{{ $tour['highlights'] }}</td>
                        </tr>
                        <tr>
                            <th>Travel notice</th>
                            <td>{{ $tour['travel_notice'] }}</td>
                        </tr>
                    </tbody>
                </table>

                <h2>Daily Itinerary</h2>
                @foreach($tour['itinerary'] as $day)
                    <div class="mb-3 pb-2" style="border-bottom: 1px solid #e2e8f0;">
                        <p class="mb-1"><strong>{{ $day['day'] }}</strong></p>
                        <p class="mb-1">{{ $day['desc'] }}</p>
                        <p class="small text-muted mb-0">
                            <strong>Accommodation:</strong> {{ $day['accommodation'] }} &nbsp;|&nbsp; <strong>Meals:</strong> {{ $day['meals'] }}
                        </p>
                    </div>
                @endforeach

                <h2 class="mt-4">What&rsquo;s Included</h2>
                <ul>
                    @foreach($included as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

                <h2>What&rsquo;s Excluded</h2>
                <ul>
                    @foreach($excluded as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

                <h2>Important Remarks</h2>
                <ul>
                    @foreach($remarks as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="frmblkright">
                <div class="shi-backleft">
                    <div class="shileft-head">Tour Summary</div>
                    <ul class="shi-destilist">
                        <li><i class="fa fa-tag"></i> <strong>Code:</strong> {{ $tour['code'] }}</li>
                        <li><i class="fa fa-clock-o"></i> <strong>Duration:</strong> {{ $tour['duration'] }}</li>
                        <li><i class="fa fa-compass"></i> <strong>Theme:</strong> {{ $tour['theme'] }}</li>
                        <li><i class="fa fa-file-text-o"></i> <strong>Permit:</strong> Tibet Travel Permit Required</li>
                    </ul>
                    <div class="mt-3 text-center">
                        <a href="{{ route('contact') }}" class="shi-btn btncol d-inline-block">Enquire Now</a>
                    </div>
                </div>

                <div class="shi-backleft">
                    <div class="shileft-head">Ask Our Experts</div>
                    <ul class="shi-destilist">
                        <li><i class="fa fa-phone-square fa-lg"></i> <a href="tel:+97715550198">+977 1 555 0198</a></li>
                        <li><i class="fa fa-whatsapp fa-lg"></i> <a href="#">WhatsApp Helpdesk</a></li>
                        <li><i class="fa fa-envelope fa-lg"></i> <a href="mailto:info@tibettrekkingtour.com">info@tibettrekkingtour.com</a></li>
                    </ul>
                </div>

                <div class="shi-backleft">
                    <div class="shileft-head">More Tibet Tours</div>
                    <ul class="shi-destilist">
                        @foreach($otherTours as $other)
                            <li>
                                <i class="fa fa-angle-double-right" aria-hidden="true"></i>
                                <a href="{{ route('tours.show', $other['slug']) }}">{{ $other['code'] }}: {{ $other['short_title'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

@endsection
