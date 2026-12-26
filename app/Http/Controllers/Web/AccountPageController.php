<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountPageController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.account.index', [
            'user' => $request->user(),
            'ordersCount' => $request->user()->orders()->count(),
            'prescriptionsCount' => $request->user()->prescriptions()->count(),
            'wishlistCount' => $request->user()->wishlistItems()->count(),
        ]);
    }

    public function orders(Request $request)
    {
        return view('pages.account.orders', [
            'orders' => $request->user()->orders()->with('items.variant.product')->latest()->paginate(10),
        ]);
    }

    public function prescriptions(Request $request)
    {
        return view('pages.account.prescriptions', [
            'prescriptions' => $request->user()->prescriptions()->latest()->get(),
        ]);
    }
}
