<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        return view('subscription.index', ['user' => auth()->user()]);
    }

    // In a real app, methods for checkout and webhook would go here.
}
