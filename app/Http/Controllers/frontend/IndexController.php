<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class IndexController extends Controller
{
    /**
     * Display the frontend home page.
     */
    public function index(): View
    {
        return view('frontend.pages.index');
    }

    /**
     * Display the combined About Us page with all 4 guides.
     */
    public function about(): View
    {
        return view('frontend.pages.about', ['activeSection' => 'all']);
    }

    /**
     * Display the Our Story page.
     */
    public function ourStory(): View
    {
        return view('frontend.pages.about', ['activeSection' => 'our-story']);
    }

    /**
     * Display the Why Travel With Us page.
     */
    public function whyTravelWithUs(): View
    {
        return view('frontend.pages.about', ['activeSection' => 'why-travel-with-us']);
    }

    /**
     * Display the Tibet Travel Permit Guide page.
     */
    public function tibetPermitGuide(): View
    {
        return view('frontend.pages.about', ['activeSection' => 'tibet-permit-guide']);
    }

    /**
     * Display the Altitude & Safety Guide page.
     */
    public function altitudeSafety(): View
    {
        return view('frontend.pages.about', ['activeSection' => 'altitude-safety']);
    }
}
