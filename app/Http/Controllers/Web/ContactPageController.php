<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class ContactPageController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }
}
