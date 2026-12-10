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
                <h1>Contact Our Lhasa &amp; Kathmandu Team</h1>
                <p>Send us your preferred Tibet dates, group size, and route (Lhasa, Nyingchi, Yamdrok, Namtso, Everest Base Camp, or Mount Kailash). Our local specialists reply within 12 hours.</p>

                <form method="POST" action="#" onsubmit="return false;" class="mt-4">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold">Full Name *</label>
                            <input type="text" class="form-control" placeholder="Enter Your Name" required>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold">Email Address *</label>
                            <input type="email" class="form-control" placeholder="Enter Your Email" required>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold">Phone / WhatsApp *</label>
                            <input type="text" class="form-control" placeholder="Enter Your Phone" required>
                        </div>
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold">Preferred Tour</label>
                            <select class="form-control">
                                <option value="">Select a Tour (Optional)</option>
                                @foreach($tours as $tour)
                                    <option value="{{ $tour['code'] }}">{{ $tour['code'] }} &mdash; {{ $tour['short_title'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="font-weight-bold">Trip Details &amp; Questions *</label>
                            <textarea class="form-control" rows="4" placeholder="Share your preferred travel dates, nationality (for permit planning), and group size..." required></textarea>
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
                        <li><i class="fa fa-map-marker"></i> Barkhor East Road, Lhasa, Tibet</li>
                        <li><i class="fa fa-map-marker"></i> Thamel Marg, Kathmandu, Nepal</li>
                        <li><i class="fa fa-phone-square"></i> <a href="tel:+97715550198">+977 1 555 0198</a></li>
                        <li><i class="fa fa-envelope"></i> <a href="mailto:info@tibettrekkingtour.com">info@tibettrekkingtour.com</a></li>
                    </ul>
                </div>

                <div class="shi-backleft">
                    <div class="shileft-head">Permit Reminder</div>
                    <p class="small mb-0" style="padding: 10px 12px; color: #334155;">
                        Please send your passport copy and itinerary <strong>15 to 20 working days</strong> before arrival in Lhasa for Tibet Travel Permit processing.
                    </p>
                </div>
            </div>
        </div>
    </div>

@endsection
