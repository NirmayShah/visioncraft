<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class StaticPageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function faq()
    {
        return view('pages.faq');
    }
}
