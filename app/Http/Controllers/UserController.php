<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        $packages      = Package::where('is_active', true)->orderBy('price')->get();
        $activePurchase = auth()->user()->activePurchases()->with('package')->latest()->first();

        return view('user.dashboard', compact('packages', 'activePurchase'));
    }

    public function subscriptions()
    {
        $activePurchases = auth()->user()->activePurchases()->with('package')->latest()->get();

        return view('user.subscriptions', compact('activePurchases'));
    }

    public function history()
    {
        $purchases = auth()->user()->purchases()->with('package')->latest()->paginate(15);

        return view('user.history', compact('purchases'));
    }
}
