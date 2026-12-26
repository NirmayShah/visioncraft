<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class CartPageController extends Controller
{
    public function index()
    {
        return view('pages.cart');
    }
}
