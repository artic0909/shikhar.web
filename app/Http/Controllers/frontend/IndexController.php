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
}
