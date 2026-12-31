@extends('frontend.layouts.app')

@section('title', 'Contact Us | Tibet Trekking Tour')

@section('content')
    <div class="bradcum">
        <div class="container">
            <div class="row">
                <ul id="breadcrumbs-one">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('contact') }}" class="current">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="staicblk">
        <div class="container">
            <div class="frmblkleft">
                <h1>{{ $contactPage->title ?? 'Contact Our Lhasa & Kathmandu Team' }}</h1>
                <p>{{ $contactPage->subtitle ?? 'Send us your preferred Tibet dates, group size, and route (Lhasa, Nyingchi, Yamdrok, Namtso, Everest Base Camp, or Mount Kailash). Our local specialists reply within 12 hours.' }}</p>

                @if(session('enquiry_success'))
                    <div class="alert alert-success mt-3">{{ session('enquiry_success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul class="mb-0 pl-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if(!empty($selectedTour) || !empty($originDetail))
                    <div class="p-3 mb-3 rounded" style="background: #fefce8; border: 1px solid #fde047; color: #1e293b; font-size: 14px;">
                        @if(!empty($originDetail))
                            <div><strong>Enquiry Source:</strong> {{ $originDetail }}</div>
                        @endif
                        @if(!empty($selectedTour))
                            <div><strong>Selected Tour:</strong> {{ $selectedTour['code'] }} &mdash; {{ $selectedTour['title'] }}</div>
                        @endif
                    </div>
                @endif

                <form method="POST" action="{{ route('enquiry.store') }}" class="mt-4">
                    @csrf
                    <input type="hidden" name="source" value="{{ old('source', $enquirySource ?? 'contact') }}" />
                    <input type="hidden" name="origin_detail" value="{{ old('origin_detail', $originDetail ?? '') }}" />
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold">Full Name *</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control" placeholder="Enter Your Name" required>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Enter Your Email" required>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold">Phone / WhatsApp *</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="Enter Your Phone" required>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold">Preferred Tour</label>
                            <select name="tour_code" class="form-control">
                                <option value="">Select a Tour (Optional)</option>
                                @foreach($tours as $tour)
                                    @php
                                        $optVal = $tour['slug'] ?: $tour['code'];
                                        $isSel = old('tour_code') !== null
                                            ? (old('tour_code') === $optVal || old('tour_code') === ($tour['code'] ?? ''))
                                            : (!empty($selectedTour) && (($selectedTour['slug'] ?? '') === ($tour['slug'] ?? '') || ($selectedTour['code'] ?? '') === ($tour['code'] ?? '')));
                                    @endphp
                                    <option value="{{ $optVal }}" @selected($isSel)>{{ $tour['code'] }} &mdash; {{ $tour['short_title'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold">Preferred Travel Dates / Month</label>
                            <input type="text" name="travel_dates" value="{{ old('travel_dates', $prefillTravelDates ?? '') }}" class="form-control" placeholder="e.g., June 2027 or Flexible">
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold">Group Size</label>
                            <input type="text" name="group_size" value="{{ old('group_size') }}" class="form-control" placeholder="e.g., 2 Travelers">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="font-weight-bold">Trip Details &amp; Questions *</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="Share your preferred travel dates, nationality (for permit planning), and group size..." required>{{ old('message') }}</textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="shi-btn btncol">Send Enquiry</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="frmblkright">
                <div class="shi-backleft">
                    <div class="shileft-head">Operations Hubs</div>
                    <ul class="shi-destilist">
                        <li><i class="fa fa-map-marker"></i> {{ $siteSettings['lhasa_address'] ?? 'Barkhor East Road, Lhasa, Tibet' }}</li>
                        <li><i class="fa fa-map-marker"></i> {{ $siteSettings['kathmandu_address'] ?? 'Thamel Marg, Kathmandu, Nepal' }}</li>
                        <li><i class="fa fa-phone-square"></i> <a href="tel:{{ preg_replace('/\s+/', '', $siteSettings['contact_phone'] ?? '+97715550198') }}">{{ $siteSettings['contact_phone'] ?? '+977 1 555 0198' }}</a></li>
                        <li><i class="fa fa-envelope"></i> <a href="mailto:{{ $siteSettings['contact_email'] ?? 'info@tibettrekkingtour.com' }}">{{ $siteSettings['contact_email'] ?? 'info@tibettrekkingtour.com' }}</a></li>
                    </ul>
                </div>

                <div class="shi-backleft">
                    <div class="shileft-head">Permit Reminder</div>
                    <p class="small mb-0" style="padding: 10px 12px; color: #334155;">
                        {{ $contactPage->content ?? 'Please send your passport copy and itinerary 15 to 20 working days before arrival in Lhasa for Tibet Travel Permit processing.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

@endsection
