<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class CheckoutPageController extends Controller
{
    public function index()
    {
        return view('pages.checkout');
    }
}
